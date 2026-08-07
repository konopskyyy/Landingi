<?php
/**
 * Stopka motywu.
 *
 * @package PoziomJedenBlog
 */
?>
</main><!-- #primary -->

<footer class="site-footer">
	<div class="pjb-container">
		<div class="footer-top">
			<div>
				<div class="brand" style="gap: 0.75rem;">
					<div class="logo-frame" style="box-shadow: 2px 2px 0 #000; padding: 6px;">
						<?php pjb_logo(); ?>
					</div>
					<p class="footer-brand pixel-font"><?php bloginfo( 'name' ); ?></p>
				</div>
				<p class="footer-desc">
					<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-arcade btn-dark btn-small">
					<?php esc_html_e( 'Wróć na stronę główną', 'poziom-jeden-blog' ); ?>
				</a>
			</div>

			<div class="footer-widgets">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php endif; ?>

				<div class="footer-widget">
					<h3 class="widget-title pixel-font"><?php esc_html_e( 'Menu', 'poziom-jeden-blog' ); ?></h3>
					<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Menu stopki', 'poziom-jeden-blog' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<p style="margin: 0;">
				&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> •
				<?php esc_html_e( 'Polska Grupa Twórców Gier', 'poziom-jeden-blog' ); ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
