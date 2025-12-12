<?php
/**
 * Custom post type and taxonomy registration.
 */

declare( strict_types=1 );

add_action( 'init', static function () {
register_post_type(
'attorney',
[
'labels' => [
'name'          => __( 'Attorneys', 'attorney-profile' ),
'singular_name' => __( 'Attorney', 'attorney-profile' ),
],
'public'       => true,
'has_archive'  => true,
'menu_icon'    => 'dashicons-businessperson',
'show_in_rest' => true,
'supports'     => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
'rewrite'      => [ 'slug' => 'attorneys' ],
]
);

register_taxonomy(
'practice_area',
'attorney',
[
'label'        => __( 'Practice Areas', 'attorney-profile' ),
'public'       => true,
'hierarchical' => true,
'show_in_rest' => true,
'rewrite'      => [ 'slug' => 'practice-area' ],
]
);
} );
