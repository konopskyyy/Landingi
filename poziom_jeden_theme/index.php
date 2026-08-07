<?php
/**
 * Lista wpisów (blog) / fallback dla motywu.
 *
 * @package PoziomJedenBlog
 */

get_header();
?>

<div class="pjb-container">
	<?php if ( ! is_front_page() ) : ?>
		<?php pjb_banner( get_bloginfo( 'name' ), get_bloginfo( 'description' ) ); ?>
	<?php endif; ?>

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
			<p style="font-weight: 700; color: #4b5563;"><?php esc_html_e( 'Zapraszamy wkrótce — nowe wpisy są już w przygotowaniu!', 'poziom-jeden-blog' ); ?></p>
		</div>

	<?php endif; ?>
</div>

<?php
get_footer();
