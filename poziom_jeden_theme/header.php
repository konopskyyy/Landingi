<?php
/**
 * Nagłówek motywu.
 *
 * @package PoziomJedenBlog
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary"><?php esc_html_e( 'Przejdź do treści', 'poziom-jeden-blog' ); ?></a>

<div aria-hidden="true">
	<div class="cloud" style="width: 8rem; height: 2.5rem; top: 5rem; opacity: 0.8; animation-duration: 35s;"></div>
	<div class="cloud" style="width: 12rem; height: 3.5rem; top: 15rem; opacity: 0.6; animation-duration: 55s; left: -200px;"></div>
	<div class="cloud" style="width: 10rem; height: 3rem; bottom: 10rem; opacity: 0.7; animation-duration: 45s; left: -150px;"></div>
</div>

<header class="site-header">
	<div class="pjb-container site-header-inner">
		<div class="header-inner">
			<div class="brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-frame floating" aria-label="<?php esc_attr_e( 'Poziom Jeden — strona główna', 'poziom-jeden-blog' ); ?>">
					<?php pjb_logo(); ?>
				</a>
				<div>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-name pixel-font">
						<?php bloginfo( 'name' ); ?>
					</a>
					<span class="brand-tag"><?php echo esc_html__( 'Blog', 'poziom-jeden-blog' ); ?></span>
				</div>
			</div>

			<button class="nav-toggle" id="pjb-nav-toggle" aria-expanded="false" aria-controls="pjb-nav" aria-label="<?php esc_attr_e( 'Otwórz menu', 'poziom-jeden-blog' ); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>

			<nav id="pjb-nav" class="main-nav" aria-label="<?php esc_attr_e( 'Menu główne', 'poziom-jeden-blog' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_id'        => '',
						'fallback_cb'    => 'pjb_nav_fallback',
					)
				);
				?>
			</nav>
		</div>
	</div>
</header>

<main id="primary" class="site-main">
