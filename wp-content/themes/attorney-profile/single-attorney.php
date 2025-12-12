<?php
/**
 * Single Attorney template.
 */

declare( strict_types=1 );

global $post;

get_header();
?>
<main id="primary" class="container py-5">
<?php while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'row g-4' ); ?>>
<div class="col-md-4">
<?php
$headshot = get_field( 'headshot' );
if ( $headshot && ! empty( $headshot['url'] ) ) :
?>
<img class="img-fluid rounded" src="<?php echo esc_url( $headshot['url'] ); ?>" alt="<?php echo esc_attr( $headshot['alt'] ?? get_the_title() ); ?>">
<?php endif; ?>
</div>
<div class="col-md-8">
<header class="mb-3">
<h1 class="display-5 mb-1"><?php the_title(); ?></h1>
<?php if ( $job_title = get_field( 'job_title' ) ) : ?>
<p class="lead mb-1"><?php echo esc_html( $job_title ); ?></p>
<?php endif; ?>
<?php if ( $firm = get_field( 'firm' ) ) : ?>
<p class="mb-0 fw-semibold"><?php echo esc_html( $firm ); ?></p>
<?php endif; ?>
<?php if ( $location = get_field( 'location' ) ) : ?>
<p class="text-muted mb-0"><?php echo esc_html( $location ); ?></p>
<?php endif; ?>
</header>

<?php if ( $short_bio = get_field( 'short_bio' ) ) : ?>
<p class="fs-5"><?php echo esc_html( $short_bio ); ?></p>
<?php endif; ?>

<?php if ( $specialties = get_field( 'specialties' ) ) : ?>
<section class="mb-4">
<h2 class="h5"><?php esc_html_e( 'Specialties', 'attorney-profile' ); ?></h2>
<ul class="list-inline">
<?php foreach ( $specialties as $specialty ) : ?>
<li class="list-inline-item badge bg-secondary text-light mb-2"><?php echo esc_html( $specialty['specialty'] ); ?></li>
<?php endforeach; ?>
</ul>
</section>
<?php endif; ?>

<?php if ( $contact = get_field( 'contact_info' ) ) : ?>
<section class="mb-4">
<h2 class="h5"><?php esc_html_e( 'Contact', 'attorney-profile' ); ?></h2>
<ul class="list-unstyled">
<?php if ( ! empty( $contact['email'] ) ) : ?>
<li><a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>"><?php echo esc_html( $contact['email'] ); ?></a></li>
<?php endif; ?>
<?php if ( ! empty( $contact['phone'] ) ) : ?>
<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9\+]/', '', $contact['phone'] ) ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a></li>
<?php endif; ?>
<?php if ( ! empty( $contact['website'] ) ) : ?>
<li><a href="<?php echo esc_url( $contact['website'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $contact['website'] ); ?></a></li>
<?php endif; ?>
</ul>
</section>
<?php endif; ?>
</div>
</article>

<?php if ( $long_bio = get_field( 'long_bio' ) ) : ?>
<section class="mt-5">
<h2 class="h4"><?php esc_html_e( 'Biography', 'attorney-profile' ); ?></h2>
<div class="content">
<?php echo wp_kses_post( wpautop( $long_bio ) ); ?>
</div>
</section>
<?php endif; ?>

<?php get_template_part( 'templates/parts/case-results' ); ?>
<?php get_template_part( 'templates/parts/testimonials' ); ?>
<?php endwhile; ?>
</main>
<?php
get_footer();
