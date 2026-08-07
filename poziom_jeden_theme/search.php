<?php
/**
 * Wyniki wyszukiwania.
 *
 * @package PoziomJedenBlog
 */

get_header();
?>

<div class="pjb-container">
	<header class="archive-header">
		<h1 class="archive-title">
			<?php
			printf(
				esc_html__( 'Szukasz: %s', 'poziom-jeden-blog' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
		<div class="archive-desc">
			<?php
			global $wp_query;
			printf(
				esc_html( _n( 'Znaleziono %s wynik.', 'Znaleziono %s wyników.', $wp_query->found_posts, 'poziom-jeden-blog' ) ),
				number_format_i18n( $wp_query->found_posts )
			);
			?>
		</div>
	</header>

	<?php get_search_form(); ?>

	<?php if ( have_posts() ) : ?>

		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>

		<?php the_posts_pagination(); ?>

	<?php else : ?>

		<div class="error-404 article-card" style="padding: 3rem 2rem;">
			<p class="pixel-font" style="font-size: 1.2rem; margin: 0 0 1rem;"><?php esc_html_e( 'Pusto!', 'poziom-jeden-blog' ); ?></p>
			<p style="font-weight: 700; color: #4b5563;"><?php esc_html_e( 'Nie znaleziono wpisów pasujących do Twojego zapytania.', 'poziom-jeden-blog' ); ?></p>
		</div>

	<?php endif; ?>
</div>

<?php
get_footer();
