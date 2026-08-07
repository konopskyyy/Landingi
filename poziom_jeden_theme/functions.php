<?php
/**
 * Poziom Jeden Blog — funkcje motywu.
 *
 * @package PoziomJedenBlog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PJB_VERSION', '1.0.0' );

/**
 * Konfiguracja motywu.
 */
function pjb_setup() {
	load_theme_textdomain( 'poziom-jeden-blog' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 96,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu główne', 'poziom-jeden-blog' ),
			'footer'  => __( 'Menu stopki', 'poziom-jeden-blog' ),
		)
	);
}
add_action( 'after_setup_theme', 'pjb_setup' );

/**
 * Zasoby (style + skrypty).
 */
function pjb_assets() {
	wp_enqueue_style(
		'pjb-fonts',
		'https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Outfit:wght@400;700;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'pjb-style',
		get_stylesheet_uri(),
		array( 'pjb-fonts' ),
		PJB_VERSION
	);

	wp_enqueue_script(
		'pjb-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		PJB_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pjb_assets' );

/**
 * Fallback menu (gdy nie ustawiono menu).
 *
 * @return void
 */
function pjb_nav_fallback() {
	if ( current_user_can( 'edit_theme_options' ) ) {
		echo '<ul><li><a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Ustaw menu', 'poziom-jeden-blog' ) . '</a></li></ul>';
	}
}

/**
 * Obszar widżetów w stopce.
 */
function pjb_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Stopka — kolumna 1', 'poziom-jeden-blog' ),
			'id'            => 'footer-1',
			'description'   => __( 'Widgety wyświetlane w stopce.', 'poziom-jeden-blog' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title pixel-font">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'pjb_widgets' );

/**
 * Długość ekscerptu.
 *
 * @param int $length Obecna długość.
 * @return int
 */
function pjb_excerpt_length( $length ) {
	return 26;
}
add_filter( 'excerpt_length', 'pjb_excerpt_length' );

/**
 * Logo — custom-logo lub fallback (pikselowy gamepad).
 *
 * @return void
 */
function pjb_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
		<rect x="18" y="6" width="8" height="28" fill="var(--m-blue)" stroke="black" stroke-width="2"/>
		<rect x="12" y="6" width="8" height="8" fill="var(--m-red)" stroke="black" stroke-width="2"/>
		<rect x="14" y="28" width="16" height="6" fill="var(--m-green)" stroke="black" stroke-width="2"/>
		<rect x="22" y="10" width="2" height="4" fill="white" fill-opacity="0.5"/>
	</svg>
	<?php
}

/**
 * Lista kategorii wpisu jako odznaki.
 *
 * @return void
 */
function pjb_posted_categories() {
	$cats = get_the_category();
	if ( empty( $cats ) ) {
		return;
	}
	echo '<span class="entry-meta-item">';
	foreach ( $cats as $i => $cat ) {
		if ( $i > 0 ) {
			echo ' / ';
		}
		echo '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	echo '</span>';
}

/**
 * Powiadomienie o treści placeholder w braku miniaturki.
 *
 * @return void
 */
function pjb_thumbnail_or_placeholder() {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( 'large' );
		return;
	}
	echo '<svg width="100%" height="100%" viewBox="0 0 640 360" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="' . esc_attr( get_the_title() ) . '">';
	echo '<rect width="640" height="360" fill="var(--m-blue)"/>';
	echo '<rect x="288" y="96" width="16" height="56" fill="white" stroke="black" stroke-width="4"/>';
	echo '<rect x="240" y="96" width="16" height="16" fill="var(--m-red)" stroke="black" stroke-width="4"/>';
	echo '<rect x="256" y="184" width="32" height="12" fill="var(--m-green)" stroke="black" stroke-width="4"/>';
	echo '<text x="640" y="330" text-anchor="end" font-family="monospace" font-size="18" font-weight="900" fill="white">' . esc_html( wp_trim_words( get_the_title(), 8, '…' ) ) . '</text>';
	echo '</svg>';
}

/**
 * Nagłówek archiwum / strony bloga.
 *
 * @return void
 */
function pjb_banner( $title = '', $desc = '' ) {
	if ( '' === $title ) {
		$title = get_bloginfo( 'name' );
	}
	if ( '' === $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	?>
	<section class="page-banner">
		<span class="page-banner-label"><?php echo esc_html__( 'Blog', 'poziom-jeden-blog' ); ?></span>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $desc ) : ?>
			<p class="banner-desc"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
	</section>
	<?php
}
