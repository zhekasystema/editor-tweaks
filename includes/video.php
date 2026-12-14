<?php
/** Ссылка на видео отдельной строкой превращается в плеер — без запросов к сервисам и без права на iframe у автора. */
defined( 'ABSPATH' ) || exit;

function edtw_player( $src ) {
	return '<div class="edtw-video" style="aspect-ratio:16/9;max-width:100%;margin:0 0 1em"><iframe src="' . esc_url( $src ) . '" style="width:100%;height:100%;border:0" allow="autoplay; encrypted-media; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>';
}
add_action( 'init', function () {
	if ( ! apply_filters( 'edtw_video', true ) ) { return; }
	wp_embed_register_handler( 'edtw_youtube', '#^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:[^\s]*&)?v=|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})[^\s]*$#i',
		function ( $m ) { return edtw_player( 'https://www.youtube.com/embed/' . $m[1] ); } );
	wp_embed_register_handler( 'edtw_rutube', '#^https?://(?:www\.)?rutube\.ru/(?:video|shorts)/([a-f0-9]{32})[^\s]*$#i',
		function ( $m ) { return edtw_player( 'https://rutube.ru/play/embed/' . $m[1] ); } );
	wp_embed_register_handler( 'edtw_vk', '#^https?://(?:www\.|m\.)?(?:vk\.com|vk\.ru|vkvideo\.ru)/(?:[^\s?]*[/?](?:z=)?)?(?:video|clip)(-?\d+)_(\d+)[^\s]*$#i',
		function ( $m ) { return edtw_player( 'https://vk.com/video_ext.php?oid=' . $m[1] . '&id=' . $m[2] . '&hd=2' ); } );
} );
