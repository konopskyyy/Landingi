<?php
/**
 * Formularz wyszukiwania.
 *
 * @package PoziomJedenBlog
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="pjb-search-field" class="screen-reader-text">
		<?php esc_html_e( 'Szukaj:', 'poziom-jeden-blog' ); ?>
	</label>
	<input type="search" id="pjb-search-field" class="search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Szukaj wpisów...', 'poziom-jeden-blog' ); ?>">
	<button type="submit" class="search-submit">
		<?php esc_html_e( 'Szukaj', 'poziom-jeden-blog' ); ?>
	</button>
</form>
