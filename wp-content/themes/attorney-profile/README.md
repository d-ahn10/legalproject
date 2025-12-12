# Attorney Profile Demo

A lightweight WordPress theme demonstrating an Attorney Profile Builder for a legal SEO agency. It combines a Custom Post Type, ACF-powered fields, Gutenberg block, and Bootstrap-styled templates to showcase agency capabilities.

## Features
- **Custom Post Type**: `attorney` with featured images, editor, and custom fields.
- **Taxonomy**: `practice_area` for filtering and organization.
- **ACF Field Group**: Headshot, job title, firm, location, short/long bios, specialties, case results, testimonials, contact info, and optional SEO fields. Includes JSON sync in `acf-json/attorney-fields.json`.
- **Templates**: `single-attorney.php` and `archive-attorney.php` render all fields with Bootstrap classes, plus reusable partials for case results and testimonials.
- **Gutenberg Block**: Server-side rendered "Attorney Grid" block supports practice area filtering, post count, and grid/row layouts.
- **Assets**: Bootstrap CSS and minimal custom styles/JS for testimonial rotation.

## Installation
1. Ensure WordPress (PHP 8+) and the free **Advanced Custom Fields** plugin are installed and active.
2. Copy the `wp-content/themes/attorney-profile` folder into your WordPress installation.
3. Activate **Attorney Profile Demo** under Appearance → Themes.
4. Verify ACF JSON sync prompt or import is available (ACF automatically reads `acf-json/attorney-fields.json`).
5. Visit **Attorneys → Add New** to create profiles, assign **Practice Areas**, and fill in ACF fields.
6. Use the **Attorney Grid** block in the block editor to place attorney listings on any page; adjust layout, count, and practice area filter in the Inspector controls.

## Mapping to Agency Skills
- **ACF Expertise**: Custom field group registration and JSON sync illustrate structured data modeling.
- **CPT & Taxonomy**: Demonstrates custom content architecture for legal SEO.
- **Gutenberg & SSR**: Server-rendered dynamic block highlights modern editor support with PHP rendering.
- **Template Craft**: Semantic, Bootstrap-ready templates for single and archive views.
- **Performance & UX**: Lean assets, CDN-hosted Bootstrap, and minimal JS keep pages fast while showcasing testimonials and case results.
