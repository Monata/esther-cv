<?php
$cv_url = esther_cv_page_url( 'cv' );
$is_portfolio = is_page() && 'portfolio' === get_post_meta( get_queried_object_id(), '_esther_cv_page', true );
?>
<footer class="footer">
	<div class="container footer-grid">
		<div>
			<h4>Esther Hyhlíková</h4>
			<p class="section-note"><?php echo $is_portfolio ? esc_html__( 'Cultural project coordinator and storyteller working at the intersection of theatre, media, and community.', 'esther-cv' ) : esc_html__( 'Cultural project coordinator and storyteller focused on EU arts organizations, theatre, media, and community.', 'esther-cv' ); ?></p>
		</div>
		<div>
			<?php if ( $cv_url ) : ?>
				<p class="small">Navigation</p>
				<nav class="tag-list" aria-label="<?php esc_attr_e( 'Footer navigation', 'esther-cv' ); ?>">
					<?php foreach ( $is_portfolio ? array( 'Home', 'Experience', 'Contact' ) : array( 'Experience', 'Skills', 'Education', 'Projects', 'Contact' ) as $label ) : ?>
						<a class="tag" href="<?php echo esc_url( $cv_url . ( 'Home' === $label ? '' : '#' . strtolower( $label ) ) ); ?>"><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
			<p class="small cv-copyright">© <?php echo esc_html( wp_date( 'Y' ) ); ?> · All rights reserved</p>
		</div>
	</div>
	<div class="container" aria-hidden="true">
		<div class="fish-stage"><div class="fish-wrap"><div class="fish-track">
			<?php get_template_part( 'parts/fish' ); ?>
		</div></div></div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
