<?php
/** Служебные и дублирующие страницы — вне поиска; страницы авторов и список пользователей гостю закрыты. */
defined( 'ABSPATH' ) || exit;

add_filter( 'wp_robots', function ( $r ) {
	$paged = (int) apply_filters( 'edtw_paged', (int) get_query_var( 'paged' ) ); // свои правила листания добавляют номер сюда
	$off   = is_search() || is_tag() || is_attachment() || is_day() || is_category( (int) get_option( 'default_category' ) ) || ( $paged > 1 && ! is_singular() );
	if ( apply_filters( 'edtw_noindex', $off ) ) {
		$r['noindex'] = true; $r['follow'] = true; unset( $r['max-image-preview'] );
	}
	return $r;
} );
// Страницы авторов дублируют ленту и выдают логины. Нужны на сайте: add_filter('edtw_hide_authors', '__return_false').
add_action( 'template_redirect', function () {
	if ( is_feed() && apply_filters( 'edtw_noindex', true ) ) { header( 'X-Robots-Tag: noindex, follow' ); }
	if ( is_author() && ! is_user_logged_in() && apply_filters( 'edtw_hide_authors', true ) ) {
		global $wp_query;
		$wp_query->set_404(); status_header( 404 ); nocache_headers();
	}
}, 1 );
add_filter( 'redirect_canonical', function ( $to ) {
	return isset( $_GET['author'] ) && ! is_user_logged_in() && apply_filters( 'edtw_hide_authors', true ) ? false : $to;
} );
add_filter( 'rest_endpoints', function ( $e ) {
	if ( is_user_logged_in() || ! apply_filters( 'edtw_hide_authors', true ) ) { return $e; }
	foreach ( array_keys( $e ) as $k ) { if ( 0 === strpos( $k, '/wp/v2/users' ) ) { unset( $e[ $k ] ); } }
	return $e;
} );
