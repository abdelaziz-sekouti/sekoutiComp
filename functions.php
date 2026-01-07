<?php
/**
 * Sekouti Foundation functions and definitions
 *
 * @package SekoutiFoundation
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * 1. Theme Setup
 */
function sekouti_foundation_setup()
{
	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	// Title tag support.
	add_theme_support('title-tag');

	// Post thumbnails.
	add_theme_support('post-thumbnails');

	// HTML5 support.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Register Navigation Menus
	register_nav_menus(array(
		'primary' => __('Primary Menu', 'sekouti-foundation'),
		'footer' => __('Footer Menu', 'sekouti-foundation'),
	));

	// Custom Logo support
	add_theme_support('custom-logo', array(
		'height' => 100,
		'width' => 400,
		'flex-height' => true,
		'flex-width' => true,
	));

	// Add support for responsive embeds.
	add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'sekouti_foundation_setup');

/**
 * 2. Enqueue Scripts & Styles
 */
function sekouti_foundation_scripts()
{
	wp_enqueue_style('sekouti-style', get_stylesheet_uri(), array(), '1.0.0');

	// Enqueue Inter font from Google
	wp_enqueue_style('sekouti-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap', array(), '1.0');

	// Enqueue Font Awesome for icons
	wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');

	// Enqueue script (only if needed) - deferring for performance
	// wp_enqueue_script( 'sekouti-main', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );
}
add_action('wp_enqueue_scripts', 'sekouti_foundation_scripts');

/**
 * 3. Security Hardening & Cleanup
 */

// Disable XML-RPC (Common attack vector)
add_filter('xmlrpc_enabled', '__return_false');

// Remove WP Version from head (Obscurity)
remove_action('wp_head', 'wp_generator');

// Disable emojis (Performance bloat)
function disable_emojis()
{
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_styles', 'print_emoji_styles');
	remove_filter('the_content_feed', 'wp_staticize_emoji');
	remove_filter('comment_text_rss', 'wp_staticize_emoji');
	remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'disable_emojis');

/**
 * 4. Helper Functions
 */

// Custom Shortcode for Responsive Google Forms wrapper
function sekouti_google_form_wrapper($atts, $content = null)
{
	return '<div class="google-form-wrapper" style="position: relative; overflow: hidden; padding-top: 56.25%;">' . do_shortcode($content) . '</div>';
}
add_shortcode('google_form_wrapper', 'sekouti_google_form_wrapper');

/**
 * 5. Maintenance Mode (Optional)
 * To enable: uncomment the function and add_action lines below
 */
/*
function sekouti_maintenance_mode() {
	if ( ! current_user_can( 'edit_themes' ) || ! is_user_logged_in() ) {
		wp_die( '<h1>Under Maintenance</h1><br>SekoutiComp is currently updating. Please check back soon.' );
	}
}
add_action( 'get_header', 'sekouti_maintenance_mode' );
*/
