<?php
/** Настройки → Помощник редактора: галочки. Хранится только список выключенного, поэтому новые удобства включены сразу. */
defined( 'ABSPATH' ) || exit;

// Разделы страницы настроек: название раздела => ключи удобств.
function edtw_groups() {
	return array(
		'Экран записи' => array( 'edtw_description', 'edtw_hide_boxes', 'edtw_remove_formats' ),
		'Текст статьи' => array( 'edtw_clean_paste', 'edtw_no_h1', 'edtw_video' ),
		'Поиск и закрытие служебных страниц' => array( 'edtw_noindex', 'edtw_hide_authors' ),
	);
}

function edtw_features() {
	return array(
		'edtw_description'    => array( 'Описание для поиска', 'Своё поле со счётчиком знаков вместо «Отрывка»; пустое заполняется началом статьи.' ),
		'edtw_hide_boxes'     => array( 'Убрать лишние блоки', 'Метки, ярлык, обсуждение, произвольные поля и ревизии скрыты на экране записи.' ),
		'edtw_remove_formats' => array( 'Убрать «Формат»', 'Блок «Заметка, галерея, видео…».' ),
		'edtw_clean_paste'    => array( 'Чистая вставка', 'Текст из Word, Google Docs и с сайтов вставляется без лишней разметки.' ),
		'edtw_no_h1'          => array( 'Запретить H1 в тексте', 'H1 на странице один (заголовок записи); в тексте он становится H2.' ),
		'edtw_video'          => array( 'Видео по ссылке', 'Ссылка на YouTube, VK или Rutube отдельной строкой превращается в плеер.' ),
		'edtw_noindex'        => array( 'Закрыть служебные страницы от поиска', 'Поиск, метки, вложения, архивы по дням, рубрика по умолчанию, страницы 2 и далее, ленты.' ),
		'edtw_hide_authors'   => array( 'Скрыть авторов от гостей', 'Страницы авторов отдают 404, список пользователей в REST закрыт.' ),
	);
}

// Приоритет 5: код темы или сайта с обычным add_filter по-прежнему сильнее галочки.
foreach ( array_keys( edtw_features() ) as $edtw_key ) {
	add_filter( $edtw_key, function ( $on ) use ( $edtw_key ) {
		return in_array( $edtw_key, (array) get_option( 'edtw_off', array() ), true ) ? false : $on;
	}, 5 );
}

add_action( 'admin_init', function () {
	register_setting( 'edtw', 'edtw_off', array(
		'sanitize_callback' => function ( $in ) {
			$all = array_keys( edtw_features() );
			// из формы приходят отмеченные галочки, а сохраняем мы выключенные
			if ( isset( $in['_form'] ) ) { return array_values( array_diff( $all, array_keys( $in ) ) ); }
			return array_values( array_intersect( $all, (array) $in ) );
		},
	) );
} );

add_action( 'admin_menu', function () {
	add_options_page( 'Помощник редактора', 'Помощник редактора', 'manage_options', 'editor-tweaks', 'edtw_settings_page' );
} );

add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/editor-tweaks.php' ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=editor-tweaks' ) ) . '">Настройки</a>' );
	return $links;
} );

function edtw_settings_page() {
	$off = (array) get_option( 'edtw_off', array() );
	echo '<div class="wrap"><h1>Помощник редактора</h1><p>Снимите галочку, чтобы выключить удобство на этом сайте.</p><form method="post" action="options.php">';
	settings_fields( 'edtw' );
	echo '<input type="hidden" name="edtw_off[_form]" value="1">';
	$all = edtw_features();
	foreach ( edtw_groups() as $title => $keys ) {
		echo '<h2>' . esc_html( $title ) . '</h2><table class="form-table" role="presentation">';
		foreach ( $keys as $key ) {
			printf( '<tr><th scope="row">%1$s</th><td><label><input type="checkbox" name="edtw_off[%2$s]" value="1"%3$s> %4$s</label></td></tr>',
				esc_html( $all[ $key ][0] ), esc_attr( $key ), checked( ! in_array( $key, $off, true ), true, false ), esc_html( $all[ $key ][1] ) );
		}
		echo '</table>';
	}
	submit_button();
	echo '</form></div>';
}
