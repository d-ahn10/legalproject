<?php
/**
 * Attorney Grid block registration and render callback.
 */

declare( strict_types=1 );

add_action( 'init', static function () {
wp_register_script(
'attorney-profile-attorney-grid-editor',
ATTORNEY_PROFILE_URI . '/assets/js/attorney-grid.js',
[ 'wp-blocks', 'wp-element', 'wp-components', 'wp-i18n', 'wp-block-editor' ],
ATTORNEY_PROFILE_VERSION,
true
);

register_block_type(
ATTORNEY_PROFILE_PATH . '/block.json',
[
'editor_script'   => 'attorney-profile-attorney-grid-editor',
'render_callback' => 'attorney_profile_render_attorney_grid',
]
);
} );

/**
 * Render the Attorney Grid block.
 *
 * @param array $attributes Block attributes.
 *
 * @return string
 */
function attorney_profile_render_attorney_grid( array $attributes = [] ): string {
$defaults = [
'practiceArea' => '',
'postsToShow'  => 6,
'layoutStyle'  => 'grid',
];
$attributes = wp_parse_args( $attributes, $defaults );

$args = [
'post_type'      => 'attorney',
'posts_per_page' => (int) $attributes['postsToShow'],
'post_status'    => 'publish',
];

if ( ! empty( $attributes['practiceArea'] ) ) {
$args['tax_query'] = [
[
'taxonomy' => 'practice_area',
'field'    => 'slug',
'terms'    => sanitize_text_field( $attributes['practiceArea'] ),
],
];
}

$query = new WP_Query( $args );

if ( ! $query->have_posts() ) {
return '<p>' . esc_html__( 'No attorneys found.', 'attorney-profile' ) . '</p>';
}

$layout_class = 'grid' === $attributes['layoutStyle'] ? 'row row-cols-1 row-cols-md-3 g-4' : 'list-group';
$card_class   = 'grid' === $attributes['layoutStyle'] ? 'col' : 'list-group-item list-group-item-action';

ob_start();
?>
<div class="attorney-grid <?php echo esc_attr( $attributes['layoutStyle'] ); ?>">
<div class="<?php echo esc_attr( $layout_class ); ?>">
<?php
while ( $query->have_posts() ) :
$query->the_post();
$headshot = get_field( 'headshot' );
$job_title = get_field( 'job_title' );
$location  = get_field( 'location' );
?>
<div class="attorney-card <?php echo esc_attr( $card_class ); ?>">
<div class="card h-100">
<?php if ( $headshot && ! empty( $headshot['url'] ) ) : ?>
<img class="card-img-top" src="<?php echo esc_url( $headshot['url'] ); ?>" alt="<?php echo esc_attr( $headshot['alt'] ?? get_the_title() ); ?>">
<?php endif; ?>
<div class="card-body">
<h3 class="card-title h5"><?php the_title(); ?></h3>
<?php if ( $job_title ) : ?>
<p class="text-muted mb-1"><?php echo esc_html( $job_title ); ?></p>
<?php endif; ?>
<?php if ( $location ) : ?>
<p class="text-muted small mb-2"><?php echo esc_html( $location ); ?></p>
<?php endif; ?>
<a class="btn btn-primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View Profile', 'attorney-profile' ); ?></a>
</div>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
<?php
wp_reset_postdata();

return (string) ob_get_clean();
}
