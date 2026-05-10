<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header" class="site-header">
	<div class="header-inner">

		<!-- Logo -->
		<div class="header-logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php bloginfo( 'name' ); ?> — Home">
				<img
					src="<?php echo esc_url( content_url( 'uploads/ks-logo.jpeg' ) ); ?>"
					alt="<?php bloginfo( 'name' ); ?>"
					width="140"
					height="auto"
					loading="eager"
				>
			</a>
		</div>

		<!-- Primary Navigation -->
		<nav id="primary-nav" class="header-nav" aria-label="<?php esc_attr_e( 'Primary', 'claude-demo' ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-menu',
				'fallback_cb'    => false,
				'depth'          => 2,
			] );
			?>
		</nav>

		<!-- CTA Button -->
		<div class="header-cta">
			<a href="tel:+10000000000" class="btn-call" aria-label="Call us">
				<span class="btn-call__icon" aria-hidden="true">&#9742;</span>
				<span class="btn-call__text">Call Us</span>
			</a>
		</div>

		<!-- Hamburger (mobile) -->
		<button
			class="hamburger"
			id="hamburger-btn"
			aria-label="Toggle navigation menu"
			aria-expanded="false"
			aria-controls="primary-nav"
		>
			<span class="hamburger__bar"></span>
			<span class="hamburger__bar"></span>
			<span class="hamburger__bar"></span>
		</button>

	</div><!-- .header-inner -->
</header><!-- #site-header -->

<main id="main-content">
