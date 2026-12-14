<?php
/** Экран записи в классическом редакторе и «Описание для поиска» (поле «Отрывок»). */
defined( 'ABSPATH' ) || exit;

// «Формат» (заметка, галерея, видео, аудио). Вернуть: add_filter('edtw_remove_formats', '__return_false').
add_action( 'after_setup_theme', function () {
	if ( apply_filters( 'edtw_remove_formats', true ) ) { remove_theme_support( 'post-formats' ); }
}, 20 );

// Блоки скрыты, а не удалены: их значения сохраняются при публикации.
add_filter( 'hidden_meta_boxes', function ( $hidden, $screen ) {
	if ( ! $screen || 'post' !== $screen->id || ! apply_filters( 'edtw_hide_boxes', true ) ) { return $hidden; }
	$off = apply_filters( 'edtw_hidden_boxes', array( 'tagsdiv-post_tag', 'slugdiv', 'commentstatusdiv', 'commentsdiv', 'trackbacksdiv', 'postcustom', 'revisionsdiv' ) );
	$on  = array( 'categorydiv', 'postimagediv', 'postexcerpt', 'authordiv' );
	return array_values( array_unique( array_merge( array_diff( $hidden, $on ), $off ) ) );
}, 20, 2 );

add_action( 'add_meta_boxes_post', function () {
	if ( ! apply_filters( 'edtw_description', true ) ) { return; }
	remove_meta_box( 'postexcerpt', 'post', 'normal' );
	add_meta_box( 'postexcerpt', 'Описание для поиска (Яндекс) и анонс', 'edtw_excerpt_box', 'post', 'normal', 'high' );
} );
function edtw_excerpt_box( $post ) {
	echo '<textarea id="excerpt" name="excerpt" rows="3" style="width:100%">' . esc_textarea( $post->post_excerpt ) . '</textarea>';
	echo '<p>Знаков: <b id="edtw-n">0</b> (лучше 120–160). Пусто — возьмётся начало статьи.</p>';
	echo '<script>(function(){var t=document.getElementById("excerpt"),n=document.getElementById("edtw-n");function c(){n.textContent=t.value.trim().length}t.addEventListener("input",c);c()})();</script>';
}

// Начало статьи без подписей к фото, обрезанное по целому слову. Доступна теме для meta description.
function edtw_first_text( $html, $len = 160 ) {
	$html = preg_replace( '#\[caption.*?\[/caption\]|<figure.*?</figure>#su', ' ', (string) $html );
	$html = preg_replace( '#^\s*https?://\S+\s*$#mu', ' ', strip_shortcodes( $html ) );
	$s    = html_entity_decode( wp_strip_all_tags( preg_replace( '#</(p|div|h\d|li)>|<br\s*/?>#i', ' ', $html ) ), ENT_QUOTES, 'UTF-8' );
	$s    = trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $s ) );
	if ( mb_strlen( $s ) <= $len ) { return $s; }
	$cut = preg_replace( '/\s+\S*$/u', '', mb_substr( $s, 0, $len + 1 ) );
	return preg_replace( '/[\s,;:.\x{2013}\x{2014}-]+$/u', '', $cut ) . '…';
}
add_filter( 'wp_insert_post_data', function ( $data ) {
	if ( ( defined( 'WP_IMPORTING' ) && WP_IMPORTING ) || ! apply_filters( 'edtw_description', true ) ) { return $data; }
	if ( 'post' === $data['post_type'] && in_array( $data['post_status'], array( 'publish', 'future' ), true ) && trim( $data['post_excerpt'] ) === '' ) {
		$data['post_excerpt'] = wp_slash( edtw_first_text( wp_unslash( $data['post_content'] ) ) );
	}
	return $data;
}, 30 );
