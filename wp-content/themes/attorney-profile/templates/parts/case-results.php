<?php
/**
 * Case results partial.
 */

declare( strict_types=1 );

$case_results = get_field( 'case_results' );

if ( empty( $case_results ) ) {
return;
}
?>
<section class="mt-5">
<h2 class="h4"><?php esc_html_e( 'Case Results', 'attorney-profile' ); ?></h2>
<div class="list-group">
<?php foreach ( $case_results as $result ) : ?>
<div class="list-group-item">
<?php if ( ! empty( $result['amount'] ) ) : ?>
<p class="fw-bold mb-1"><?php echo esc_html( $result['amount'] ); ?></p>
<?php endif; ?>
<?php if ( ! empty( $result['description'] ) ) : ?>
<p class="mb-0"><?php echo esc_html( $result['description'] ); ?></p>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>
</section>
