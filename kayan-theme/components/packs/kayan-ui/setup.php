<?php 
require_once __DIR__ . '/helpers.php';

if ( ! function_exists( 'kayan_ui_filter_category_term_link' ) ) {
	function kayan_ui_filter_category_term_link( $url, $term, $taxonomy ) {
		if ( $taxonomy !== 'category' || empty( $term->term_id ) ) {
			return $url;
		}
		$landing = trim( (string) get_term_meta( $term->term_id, 'kayan_landing_url', true ) );
		if ( $landing !== '' ) {
			return $landing;
		}
		$landing_post = absint( get_term_meta( $term->term_id, 'kayan_landing_post_id', true ) );
		if ( $landing_post ) {
			$permalink = get_permalink( $landing_post );
			if ( $permalink && ! is_wp_error( $permalink ) ) {
				return $permalink;
			}
		}
		return $url;
	}
}
add_filter( 'term_link', 'kayan_ui_filter_category_term_link', 10, 3 );

function kayan_ui_enqueue_fixes() {
	if ( is_admin() ) {
		return;
	}
	wp_enqueue_script(
		'kayan-ui-fixes',
		get_template_directory_uri() . '/components/packs/kayan-ui/kayan-ui-fixes.js',
		array( 'jquery', 'yourcolor-init' ),
		'2027.1.4',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'kayan_ui_enqueue_fixes', 20 );
