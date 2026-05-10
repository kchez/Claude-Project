<?php

defined( 'ABSPATH' ) || exit;

function claude_demo_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( [
		'primary'      => __( 'Primary Menu', 'claude-demo' ),
		'footer-main'  => __( 'Footer — Main Pages', 'claude-demo' ),
		'footer-useful' => __( 'Footer — Useful Links', 'claude-demo' ),
		'footer-legal' => __( 'Footer — Legal', 'claude-demo' ),
	] );
}
add_action( 'after_setup_theme', 'claude_demo_setup' );

function claude_demo_enqueue() {
	wp_enqueue_style(
		'claude-demo-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Inter:wght@400;500;600;700&display=swap',
		[],
		null
	);
	wp_enqueue_style(
		'claude-demo-style',
		get_stylesheet_uri(),
		[ 'claude-demo-fonts' ],
		wp_get_theme()->get( 'Version' )
	);
	wp_enqueue_script(
		'claude-demo-main',
		get_template_directory_uri() . '/js/main.js',
		[],
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'claude_demo_enqueue' );
