<?php
/** WordPress integration for Esther Hyhlíková's CV and portfolio. */

defined( 'ABSPATH' ) || exit;

function esther_cv_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script', 'search-form', 'gallery', 'caption' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'styles.css', 'style.css' ) );
}
add_action( 'after_setup_theme', 'esther_cv_theme_setup' );

function esther_cv_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'esther-cv-original', get_theme_file_uri( 'styles.css' ), array(), $version );
	wp_enqueue_style( 'esther-cv-theme', get_stylesheet_uri(), array( 'esther-cv-original' ), $version );
	wp_enqueue_script( 'esther-cv-email', get_theme_file_uri( 'main.js' ), array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'esther_cv_assets' );

/** Resolve imported pages by their marker, including after a slug or domain change. */
function esther_cv_page_url( $role ) {
	static $urls = null;
	if ( null === $urls ) {
		$urls = array( 'cv' => '', 'portfolio' => '' );
		$pages = get_posts( array(
			'post_type'        => 'page',
			'post_status'      => is_user_logged_in() ? array( 'publish', 'draft', 'pending', 'private' ) : 'publish',
			'numberposts'      => -1,
			'meta_key'         => '_esther_cv_page',
			'suppress_filters' => false,
		) );
		foreach ( $pages as $page ) {
			$key = get_post_meta( $page->ID, '_esther_cv_page', true );
			if ( ! array_key_exists( $key, $urls ) ) {
				continue;
			}
			if ( 'publish' === $page->post_status ) {
				$urls[ $key ] = get_permalink( $page );
			} elseif ( ! $urls[ $key ] && current_user_can( 'edit_post', $page->ID ) ) {
				$urls[ $key ] = get_preview_post_link( $page );
			}
		}
	}
	return $urls[ $role ] ?? '';
}

/** Adjust only the imported contact and navigation buttons. Editors can change any link. */
function esther_cv_button_links( $content, $block ) {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	$email   = in_array( 'cv-email', $classes, true );
	if ( ! $email && ! in_array( 'cv-page-link', $classes, true ) ) {
		return $content;
	}
	$link = new WP_HTML_Tag_Processor( $content );
	if ( ! $link->next_tag( 'a' ) ) {
		return $content;
	}
	$href = (string) $link->get_attribute( 'href' );
	if ( $email ) {
		if ( ! preg_match( '/^mailto:([^@?]+)@([^@?]+)\.([^@.?]+)$/i', $href, $parts ) || ! is_email( substr( $href, 7 ) ) ) {
			return $content;
		}
		$link->set_attribute( 'href', '#' );
		$link->set_attribute( 'data-email-user', $parts[1] );
		$link->set_attribute( 'data-email-domain', $parts[2] );
		$link->set_attribute( 'data-email-tld', $parts[3] );
		$link->set_attribute( 'aria-live', 'polite' );
		$fallback = sprintf( '<noscript><a class="cta" href="mailto:%s">%s</a></noscript>', esc_attr( antispambot( substr( $href, 7 ) ) ), esc_html__( 'Email Esther', 'esther-cv' ) );
		return $link->get_updated_html() . $fallback;
	}

	// The WordPress importer may have already remapped the original origin to this installation.
	foreach ( array( 'https://www.estherhyhlikova.cv', untrailingslashit( home_url() ) ) as $origin ) {
		if ( $origin . '/portfolio.html' === $href ) {
			$target = esther_cv_page_url( 'portfolio' );
		} elseif ( $origin . '/index.html#contact' === $href ) {
			$cv     = esther_cv_page_url( 'cv' );
			$target = $cv ? $cv . '#contact' : '';
		} else {
			continue;
		}
		if ( ! $target ) {
			return '';
		}
		$link->set_attribute( 'href', $target );
		break;
	}
	return $link->get_updated_html();
}
add_filter( 'render_block_core/button', 'esther_cv_button_links', 10, 2 );

/** Keep bookmarks to the old static pages working when the domain moves to WordPress. */
function esther_cv_legacy_urls() {
	$path = untrailingslashit( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ) );
	foreach ( array( '/index.html' => 'cv', '/portfolio.html' => 'portfolio' ) as $legacy => $role ) {
		if ( wp_parse_url( home_url( $legacy ), PHP_URL_PATH ) !== $path ) {
			continue;
		}
		$target = esther_cv_page_url( $role );
		if ( ! $target || untrailingslashit( (string) wp_parse_url( $target, PHP_URL_PATH ) ) === $path ) {
			return;
		}
		wp_safe_redirect( $target, is_user_logged_in() ? 302 : 301 );
		exit;
	}
}
add_action( 'template_redirect', 'esther_cv_legacy_urls', 1 );
