<?php
/**
 * Testimonials partial.
 */

declare( strict_types=1 );

$testimonials = get_field( 'testimonials' );

if ( empty( $testimonials ) ) {
return;
}
?>
<section class="mt-5" id="attorney-testimonials">
<h2 class="h4"><?php esc_html_e( 'Testimonials', 'attorney-profile' ); ?></h2>
<div class="testimonial-slider position-relative">
<?php foreach ( $testimonials as $index => $testimonial ) : ?>
<blockquote class="bg-light p-4 rounded <?php echo 0 === $index ? 'active' : ''; ?>">
<p class="mb-2">&ldquo;<?php echo esc_html( $testimonial['quote'] ); ?>&rdquo;</p>
<footer class="blockquote-footer mb-0"><?php echo esc_html( $testimonial['name'] ); ?></footer>
</blockquote>
<?php endforeach; ?>
</div>
</section>
