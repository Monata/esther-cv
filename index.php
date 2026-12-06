<?php get_header(); ?>
<main id="main-content">
	<?php if ( is_singular() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( get_post_meta( get_the_ID(), '_esther_cv_page', true ) ) : ?>
				<?php the_content(); ?>
			<?php else : ?>
				<article class="container section">
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endif; ?>
		<?php endwhile; ?>
	<?php else : ?>
		<div class="container section">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
				<?php endwhile; ?>
				<?php the_posts_navigation(); ?>
			<?php else : ?>
				<h1><?php echo is_404() ? esc_html__( 'Page not found', 'esther-cv' ) : esc_html__( 'No posts found', 'esther-cv' ); ?></h1>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'esther-cv' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
