<?php
/**
 * MKDev Mini Theme for Builders — functions.php
 *
 * Registers all WordPress theme support hooks that visual builders
 * and plugins rely on. No styles are loaded and no layout is imposed —
 * your builder handles all of that.
 *
 * Compatible with:
 *   - Builderius
 *   - Bricks Builder
 *   - Breakdance
 *   - Oxygen 4.9 / Oxygen 6
 *   - Gutenberg (block editor)
 *   - Any builder following WordPress standards
 *
 * @package mkdev-mini-theme
 * @version 2.0
 * @author  Martin Karpowski <https://www.mkdev.de>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ─────────────────────────────────────────────────────────────────────────────
//  Theme Setup
// ─────────────────────────────────────────────────────────────────────────────

add_action( 'after_setup_theme', 'mkdev_mini_theme_setup' );

function mkdev_mini_theme_setup() {

	// Let WordPress manage the document <title> tag automatically.
	// Required for proper SEO plugin integration (Yoast, RankMath, etc.)
	add_theme_support( 'title-tag' );

	// Enable featured images (thumbnails) for all post types.
	// Fixes the missing featured image meta box on posts, pages, and CPTs.
	add_theme_support( 'post-thumbnails' );

	// Add RSS feed <link> tags to <head> automatically.
	add_theme_support( 'automatic-feed-links' );

	// HTML5 markup for core WordPress output.
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Gutenberg: enable wide and full-width block alignment.
	// Required for .alignwide / .alignfull to work in the block editor.
	add_theme_support( 'align-wide' );

	// Gutenberg: register an editor stylesheet.
	// The file is intentionally empty — builders control all styling.
	add_editor_style( 'editor-style.css' );

	// Gutenberg: allow responsive scaling of embedded content (YouTube, etc.)
	add_theme_support( 'responsive-embeds' );

	// Gutenberg: allow custom CSS units (rem, vh, vw, etc.) in the editor.
	add_theme_support( 'custom-units' );

	// Gutenberg: enable custom spacing scale in the editor.
	add_theme_support( 'custom-spacing' );

	// Custom logo — used by some builders and plugins for brand output.
	add_theme_support( 'custom-logo', array(
		'height'      => 200,
		'width'       => 600,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Register navigation menu locations.
	// Builders (Bricks, Breakdance, Builderius) can bind to these locations.
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'mkdev-mini-theme' ),
		'footer'  => esc_html__( 'Footer Menu', 'mkdev-mini-theme' ),
		'mobile'  => esc_html__( 'Mobile Menu', 'mkdev-mini-theme' ),
	) );
}

// ─────────────────────────────────────────────────────────────────────────────
//  Content Width
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Set a default content width in pixels.
 * Builders typically override this, but it's required as a sane fallback
 * for media embeds, image sizing, and oEmbed max-width calculations.
 */
if ( ! isset( $content_width ) ) {
	$content_width = 1200;
}

// ─────────────────────────────────────────────────────────────────────────────
//  No styles or scripts are enqueued.
//  Your visual builder manages all CSS and JS on the front end.
// ─────────────────────────────────────────────────────────────────────────────
