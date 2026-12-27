<?php
/**
 * TONA Lodge theme functions
 * Built by AppsValle · ValleSites — https://appsvalle.com
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! function_exists( 'tona_setup' ) ) :
function tona_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 84,
		'width'       => 300,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'tona-lodge' ),
		'footer_explore' => __( 'Footer — Explore', 'tona-lodge' ),
		'footer_visit'   => __( 'Footer — Visit', 'tona-lodge' ),
	) );
}
endif;
add_action( 'after_setup_theme', 'tona_setup' );

/**
 * Enqueue Google Fonts, stylesheet and scripts.
 */
function tona_assets() {
	wp_enqueue_style( 'tona-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'tona-main', get_template_directory_uri() . '/assets/main.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'tona_assets' );

/**
 * Image-slot helper.
 *
 * Renders a .photo block. If a real photo exists at /images/{$slug}.jpg (or .webp/.png)
 * it is embedded; otherwise the supplied SVG placeholder is shown with a filename tag.
 * Drop your copyrighted TONA photos into the theme's /images/ folder using the slug
 * filenames shown in each placeholder tag and they appear automatically.
 *
 * @param string $slug    Image base name, e.g. 'hero-pare-mountains'.
 * @param string $alt     Alt text.
 * @param string $svg     Fallback inline SVG markup.
 * @param string $dims    Recommended dimensions label, e.g. '2400×1400'.
 * @param string $classes Extra classes for the wrapper.
 */
function tona_photo( $slug, $alt, $svg, $dims = '', $classes = '' ) {
	$dir = get_template_directory() . '/images/';
	$uri = get_template_directory_uri() . '/images/';
	$exts = array( 'jpg', 'jpeg', 'webp', 'png' );
	$found = '';
	foreach ( $exts as $e ) {
		if ( file_exists( $dir . $slug . '.' . $e ) ) { $found = $uri . $slug . '.' . $e; break; }
	}
	$has = $found ? ' has-img' : '';
	echo '<div class="photo' . esc_attr( $has . ( $classes ? ' ' . $classes : '' ) ) . '">';
	if ( $found ) {
		echo '<img src="' . esc_url( $found ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" />';
	} else {
		echo $svg; // trusted inline SVG defined in template
		echo '<span class="ph-tag">&#9635; ' . esc_html( $slug . '.jpg' ) . ( $dims ? ' &mdash; ' . esc_html( $dims ) : '' ) . '</span>';
	}
	echo '</div>';
}

/**
 * Fallback brand mark (used if no custom logo set).
 */
function tona_logo_mark( $stroke = '#15352a', $accent = '#e7c98a' ) {
	return '<svg class="mark" viewBox="0 0 48 48" fill="none" aria-hidden="true">'
		. '<circle cx="24" cy="24" r="23" stroke="' . esc_attr( $stroke ) . '" stroke-width="2"/>'
		. '<path d="M9 33 L19 17 L26 27 L31 20 L39 33 Z" fill="#3e6b4a"/>'
		. '<path d="M9 33 L19 17 L24 25 L20 33 Z" fill="' . esc_attr( $accent ) . '"/>'
		. '<circle cx="33" cy="15" r="4" fill="#c39a55"/></svg>';
}

function tona_default_menu() {
 $items=['#stay'=>'Stay','#experiences'=>'Experiences','#visit'=>'Getting here','#story'=>'Our story','#press'=>'Journal'];
 echo '<ul id="menu" class="menu">';
 foreach($items as $href=>$label) echo '<li><a href="'.esc_url(home_url('/').$href).'">'.esc_html($label).'</a></li>';
 echo '</ul>';
}
require_once __DIR__.'/inc/site.php';
