<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<noscript><style>.wp-block-button.cv-email { display: none; }</style></noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'esther-cv' ); ?></a>
<?php $cv_url = esther_cv_page_url( 'cv' ); ?>
<header class="site-header">
	<div class="container navbar">
		<a class="brand" href="<?php echo esc_url( $cv_url ?: home_url( '/' ) ); ?>">Esther Hyhlíková</a>
		<nav class="nav-links" aria-label="<?php esc_attr_e( 'Main navigation', 'esther-cv' ); ?>">
			<?php if ( $cv_url ) : ?>
				<?php foreach ( array( 'Experience', 'Skills', 'Education', 'Projects', 'Volunteer', 'Contact' ) as $label ) : ?>
					<a href="<?php echo esc_url( $cv_url . '#' . strtolower( $label ) ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			<?php endif; ?>
			<?php if ( esther_cv_page_url( 'portfolio' ) ) : ?>
				<a href="<?php echo esc_url( esther_cv_page_url( 'portfolio' ) ); ?>">Portfolio</a>
			<?php endif; ?>
		</nav>
	</div>
</header>
