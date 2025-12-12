<?php
/**
 * Theme setup and assets.
 */

declare( strict_types=1 );

add_action( 'after_setup_theme', static function () {
add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'script', 'style' ] );
add_theme_support( 'editor-styles' );
add_editor_style( 'assets/css/main.css' );

register_nav_menus(
[
'primary' => __( 'Primary Menu', 'attorney-profile' ),
]
);
} );

add_action( 'wp_enqueue_scripts', static function () {
wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', [], '5.3.3' );
wp_enqueue_style( 'attorney-profile-main', ATTORNEY_PROFILE_URI . '/assets/css/main.css', [ 'bootstrap' ], ATTORNEY_PROFILE_VERSION );

if ( is_singular( 'attorney' ) ) {
wp_enqueue_script( 'attorney-profile-testimonials', ATTORNEY_PROFILE_URI . '/assets/js/testimonials.js', [], ATTORNEY_PROFILE_VERSION, true );
}
} );
