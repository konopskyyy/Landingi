<?php
/**
 * Karta wpisu w gridzie.
 *
 * @package PoziomJedenBlog
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<a class="post-card-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php pjb_thumbnail_or_placeholder(); ?>
	</a>

	<div class="post-card-body">
		<div class="post-card-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php if ( has_category() ) : ?>
				&nbsp;•&nbsp;<?php the_category( ', ' ); ?>
			<?php endif; ?>
		</div>

		<h2 class="post-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<div class="post-card-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a class="btn-arcade btn-blue" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Czytaj dalej', 'poziom-jeden-blog' ); ?> →
		</a>
	</div>
</article>
