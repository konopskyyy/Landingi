<?php
/**
 * Archiwa (kategorie, tagi, daty, autor).
 *
 * @package PoziomJedenBlog
 */

get_header();
?>

<div class="pjb-container">
	<header class="archive-header">
		<h1 class="archive-title">
			<?php
			if ( is_category() ) {
				single_cat_title();
			} elseif ( is_tag() ) {
				printf( esc_html__( 'Tag: %s', 'poziom-jeden-blog' ), '<span>' . single_tag_title( '', false ) . '</span>' );
			} elseif ( is_author() ) {
				printf( esc_html__( 'Autor: %s', 'poziom-jeden-blog' ), '<span>' . get_the_author() . '</span>' );
			} elseif ( is_day() ) {
				printf( esc_html__( 'Dzień: %s', 'poziom-jeden-blog' ), get_the_date() );
			} elseif ( is_month() ) {
				printf( esc_html__( 'Miesiąc: %s', 'poziom-jeden-blog' ), get_the_date( 'F Y' ) );
			} elseif ( is_year() ) {
				printf( esc_html__( 'Rok: %s', 'poziom-jeden-blog' ), get_the_date( 'Y' ) );
			} else {
				esc_html_e( 'Archiwum', 'poziom-jeden-blog' );
			}
			?>
		</h1>
		<?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
	</header>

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
			<p class="pixel-font" style="font-size: 1.2rem; margin: 0 0 1rem;"><?php esc_html_e( 'Brak wpisów', 'poziom-jeden-blog' ); ?></p>
			<p style="font-weight: 700; color: #4b5563;"><?php esc_html_e( 'Spróbuj innych słów kluczowych.', 'poziom-jeden-blog' ); ?></p>
		</div>

	<?php endif; ?>
</div>

<?php
get_footer();
