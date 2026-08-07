<?php
/**
 * Pojedynczy wpis.
 *
 * @package PoziomJedenBlog
 */

get_header();
?>

<div class="pjb-container single-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content', 'single' );

		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;

		the_post_navigation(
			array(
				'prev_text' => '<span class="btn-arcade btn-yellow">' . esc_html__( '← Poprzedni', 'poziom-jeden-blog' ) . '</span>',
				'next_text' => '<span class="btn-arcade btn-yellow">' . esc_html__( 'Następny →', 'poziom-jeden-blog' ) . '</span>',
			)
		);
	endwhile;
	?>
</div>

<?php
get_footer();
