<?php
/**
 * Archive template for attorneys.
 */

declare( strict_types=1 );

get_header();
?>
<main id="primary" class="container py-5">
<header class="mb-4">
<h1 class="display-5"><?php post_type_archive_title(); ?></h1>
<?php if ( $description = get_the_archive_description() ) : ?>
<div class="lead text-muted"><?php echo wp_kses_post( $description ); ?></div>
<?php endif; ?>
</header>

<div class="row row-cols-1 row-cols-md-3 g-4">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<?php
$headshot = get_field( 'headshot' );
$job_title = get_field( 'job_title' );
$location  = get_field( 'location' );
?>
<div class="col">
<article <?php post_class( 'card h-100' ); ?>>
<?php if ( $headshot && ! empty( $headshot['url'] ) ) : ?>
<img class="card-img-top" src="<?php echo esc_url( $headshot['url'] ); ?>" alt="<?php echo esc_attr( $headshot['alt'] ?? get_the_title() ); ?>">
<?php endif; ?>
<div class="card-body">
<h2 class="card-title h5"><?php the_title(); ?></h2>
<?php if ( $job_title ) : ?>
<p class="text-muted mb-1"><?php echo esc_html( $job_title ); ?></p>
<?php endif; ?>
<?php if ( $location ) : ?>
<p class="text-muted small mb-2"><?php echo esc_html( $location ); ?></p>
<?php endif; ?>
<a class="btn btn-outline-primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View Profile', 'attorney-profile' ); ?></a>
</div>
</article>
</div>
<?php endwhile; else : ?>
<p><?php esc_html_e( 'No attorneys found.', 'attorney-profile' ); ?></p>
<?php endif; ?>
</div>

<?php the_posts_pagination( [ 'mid_size' => 2 ] ); ?>
</main>
<?php
get_footer();
