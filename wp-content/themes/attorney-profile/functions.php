<?php
/**
 * Theme bootstrap file.
 */

declare( strict_types=1 );

define( 'ATTORNEY_PROFILE_VERSION', '1.0.0' );

define( 'ATTORNEY_PROFILE_PATH', get_template_directory() );
define( 'ATTORNEY_PROFILE_URI', get_template_directory_uri() );

require_once ATTORNEY_PROFILE_PATH . '/inc/setup.php';
require_once ATTORNEY_PROFILE_PATH . '/inc/cpt-taxonomies.php';
require_once ATTORNEY_PROFILE_PATH . '/inc/blocks/attorney-grid.php';

/**
 * Register ACF field groups if ACF is active.
 */
function attorney_profile_register_acf_fields(): void {
if ( ! function_exists( 'acf_add_local_field_group' ) ) {
return;
}

acf_add_local_field_group(
[
'key'    => 'group_attorney_profile',
'title'  => __( 'Attorney Profile', 'attorney-profile' ),
'fields' => [
[
'key'   => 'field_headshot',
'label' => __( 'Headshot', 'attorney-profile' ),
'name'  => 'headshot',
'type'  => 'image',
'return_format' => 'array',
'preview_size'  => 'thumbnail',
'library'       => 'all',
],
[
'key'   => 'field_job_title',
'label' => __( 'Job Title', 'attorney-profile' ),
'name'  => 'job_title',
'type'  => 'text',
],
[
'key'   => 'field_firm',
'label' => __( 'Firm', 'attorney-profile' ),
'name'  => 'firm',
'type'  => 'text',
],
[
'key'   => 'field_location',
'label' => __( 'Location', 'attorney-profile' ),
'name'  => 'location',
'type'  => 'text',
],
[
'key'   => 'field_short_bio',
'label' => __( 'Short Bio', 'attorney-profile' ),
'name'  => 'short_bio',
'type'  => 'textarea',
'rows'  => 3,
],
[
'key'   => 'field_long_bio',
'label' => __( 'Long Bio', 'attorney-profile' ),
'name'  => 'long_bio',
'type'  => 'wysiwyg',
'tabs' => 'all',
'toolbar' => 'full',
],
[
'key'   => 'field_specialties',
'label' => __( 'Specialties', 'attorney-profile' ),
'name'  => 'specialties',
'type'  => 'repeater',
'layout' => 'table',
'button_label' => __( 'Add Specialty', 'attorney-profile' ),
'sub_fields' => [
[
'key'   => 'field_specialty_item',
'label' => __( 'Specialty', 'attorney-profile' ),
'name'  => 'specialty',
'type'  => 'text',
],
],
],
[
'key'   => 'field_case_results',
'label' => __( 'Case Results', 'attorney-profile' ),
'name'  => 'case_results',
'type'  => 'repeater',
'layout' => 'row',
'button_label' => __( 'Add Case Result', 'attorney-profile' ),
'sub_fields' => [
[
'key'   => 'field_case_amount',
'label' => __( 'Amount', 'attorney-profile' ),
'name'  => 'amount',
'type'  => 'text',
],
[
'key'   => 'field_case_description',
'label' => __( 'Description', 'attorney-profile' ),
'name'  => 'description',
'type'  => 'textarea',
'rows'  => 2,
],
],
],
[
'key'   => 'field_testimonials',
'label' => __( 'Testimonials', 'attorney-profile' ),
'name'  => 'testimonials',
'type'  => 'repeater',
'layout' => 'row',
'button_label' => __( 'Add Testimonial', 'attorney-profile' ),
'sub_fields' => [
[
'key'   => 'field_testimonial_name',
'label' => __( 'Name', 'attorney-profile' ),
'name'  => 'name',
'type'  => 'text',
],
[
'key'   => 'field_testimonial_quote',
'label' => __( 'Quote', 'attorney-profile' ),
'name'  => 'quote',
'type'  => 'textarea',
'rows'  => 3,
],
],
],
[
'key'   => 'field_contact_info',
'label' => __( 'Contact Info', 'attorney-profile' ),
'name'  => 'contact_info',
'type'  => 'group',
'sub_fields' => [
[
'key'   => 'field_contact_email',
'label' => __( 'Email', 'attorney-profile' ),
'name'  => 'email',
'type'  => 'email',
],
[
'key'   => 'field_contact_phone',
'label' => __( 'Phone', 'attorney-profile' ),
'name'  => 'phone',
'type'  => 'text',
],
[
'key'   => 'field_contact_website',
'label' => __( 'Website', 'attorney-profile' ),
'name'  => 'website',
'type'  => 'url',
],
],
],
[
'key'   => 'field_seo',
'label' => __( 'SEO', 'attorney-profile' ),
'name'  => 'seo',
'type'  => 'group',
'sub_fields' => [
[
'key'   => 'field_seo_title',
'label' => __( 'SEO Title', 'attorney-profile' ),
'name'  => 'seo_title',
'type'  => 'text',
],
[
'key'   => 'field_seo_description',
'label' => __( 'SEO Description', 'attorney-profile' ),
'name'  => 'seo_description',
'type'  => 'textarea',
'rows'  => 3,
],
],
],
],
'location' => [
[
[
'param'    => 'post_type',
'operator' => '==',
'value'    => 'attorney',
],
],
],
]
);
}
add_action( 'acf/init', 'attorney_profile_register_acf_fields' );
