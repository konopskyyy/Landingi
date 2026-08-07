<?php
/**
 * Strona błędu 404.
 *
 * @package PoziomJedenBlog
 */

get_header();
?>

<div class="pjb-container">
	<div class="single-wrap">
		<section class="error-404 article-card" style="padding: 4rem 2rem;">
			<p class="code pixel-font">404</p>
			<h1 class="archive-title" style="text-shadow: none; color: #000; font-size: 2rem; margin: 0 0 1rem;">
				<?php esc_html_e( 'Poziom nie istnieje!', 'poziom-jeden-blog' ); ?>
			</h1>
			<p style="font-weight: 700; color: #4b5563; max-width: 480px; margin: 0 auto 2rem;">
				<?php esc_html_e( 'Wygląda na to, że poszukiwany poziom nie został jeszcze zaprojektowany. Może znajdziesz coś innego?', 'poziom-jeden-blog' ); ?>
			</p>

			<?php get_search_form(); ?>

			<div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-arcade btn-green">
					<?php esc_html_e( 'Start', 'poziom-jeden-blog' ); ?>
				</a>
			</div>
		</section>
	</div>
</div>

<?php
get_footer();
