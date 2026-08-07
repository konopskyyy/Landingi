<?php
/**
 * Treść pojedynczego wpisu.
 *
 * @package PoziomJedenBlog
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="article-card">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article-thumb">
				<?php the_post_thumbnail( 'full' ); ?>
			</div>
		<?php endif; ?>

		<div class="article-content">
			<header>
				<h1><?php the_title(); ?></h1>

				<div class="entry-meta">
					<span class="entry-meta-item">
						<?php
						echo esc_html(
							sprintf(
								/* translators: %s: nazwa autora. */
								__( 'Autor: %s', 'poziom-jeden-blog' ),
								get_the_author()
							)
						);
						?>
					</span>
					<span class="entry-meta-item">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</span>
					<?php pjb_posted_categories(); ?>
				</div>
			</header>

			<div class="entry-content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="pagination">',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php if ( has_tag() ) : ?>
				<div class="tags-list">
					<?php the_tags( '', '', '' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</article>
