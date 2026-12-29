<?php
/**
 * Single Outlet Template
 *
 * Mengarahkan akses single post 'cleanique_outlet' ke canonical pretty URL /mitra/<slug>/
 * atau merender template page-detail-mitra.php.
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id   = get_the_ID();
$post_slug = get_post_field( 'post_name', $post_id );

if ( ! empty( $post_slug ) ) {
	wp_safe_redirect( home_url( '/mitra/' . $post_slug . '/' ), 301 );
	exit;
}

require get_template_directory() . '/page-detail-mitra.php';
