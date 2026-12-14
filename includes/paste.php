<?php
/** Вставка из Word и с сайтов: остаётся только структура текста, без span, стилей, пустых строк и разрывов. */
defined( 'ABSPATH' ) || exit;

// Выключить: add_filter('edtw_clean_paste', '__return_false'). Действует на вкладке «Визуально».
// В списке стилей редактора нет «Заголовка 1».
add_filter( 'tiny_mce_before_init', function ( $init ) {
	if ( apply_filters( 'edtw_no_h1', true ) ) { $init['block_formats'] = 'Абзац=p;Заголовок 2=h2;Заголовок 3=h3;Заголовок 4=h4;Преформатированный=pre'; }
	return $init;
} );

add_filter( 'tiny_mce_before_init', function ( $init ) {
	if ( ! apply_filters( 'edtw_clean_paste', true ) ) { return $init; }
	$init['paste_preprocess'] = <<<'JS'
function (plugin, args) {
	var h = args.content;
	// копирование внутри самого редактора (картинки с подписями) не трогаем
	if (args.internal || /wp-image-|wp-caption|\[caption/.test(h)) { return; }
	// Google Docs: обёртка <b> вокруг всего текста и жирный/курсив стилями, а не тегами
	if (/docs-internal-guid/.test(h)) {
		h = h.replace(/<b\b[^>]*docs-internal-guid[^>]*>([\s\S]*)<\/b>/i, '$1')
			.replace(/<span\b([^>]*)>([\s\S]*?)<\/span>/gi, function (m, a, t) {
				if (/text-decoration(-line)?:\s*underline/i.test(a)) { t = '<u>' + t + '</u>'; }
				if (/font-style:\s*italic/i.test(a)) { t = '<em>' + t + '</em>'; }
				if (/font-weight:\s*(bold|[6-9]00)/i.test(a)) { t = '<strong>' + t + '</strong>'; }
				return t;
			})
			.replace(/(<a\b[^>]*>)([\s\S]*?)(<\/a>)/gi, function (m, o, t, c) { return o + t.replace(/<\/?u>/gi, '') + c; })
			.replace(/<li([^>]*)>\s*<p[^>]*>([\s\S]*?)<\/p>\s*<\/li>/gi, '<li$1>$2</li>');
	}
	h = h.replace(/<!--[\s\S]*?-->/g, '')
		.replace(/<(style|script|xml|title)\b[\s\S]*?<\/\1>/gi, '')
		.replace(/<\/?(span|font|meta|link|center|o:p|v:[a-z]+|w:[a-z]+)\b[^>]*>/gi, '')
		.replace(/<(\/?)(div|section|article)\b[^>]*>/gi, /<p\b/i.test(h) ? '' : '<$1p>')
		.replace(/\s(style|class|id|lang|dir|align|width|height|valign|bgcolor|data-[\w-]+)\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '')
		.replace(/<(\/?)h1\b/gi, '<$1h2') // H1 на странице один: это заголовок статьи (отключается в PHP ниже)
		.replace(/&nbsp;| /g, ' ')
		.replace(/(<br\s*\/?>\s*){2,}/gi, '</p><p>')
		.replace(/<(p|h[1-6]|li|strong|b|em|i|u)>(\s|<br\s*\/?>)*<\/\1>/gi, ' ')
		.replace(/<p>(\s|<br\s*\/?>)*<\/p>/gi, '')
		.replace(/(<\/(p|h[1-6]|ul|ol)>)(\s*<br\b[^>]*>)+/gi, '$1')
		.replace(/[ \t]{2,}/g, ' ');
	args.content = h;
}
JS;
	if ( ! apply_filters( 'edtw_no_h1', true ) ) {
		$init['paste_preprocess'] = preg_replace( '#^.*H1 на странице один.*\R#mu', '', $init['paste_preprocess'] );
	}
	return $init;
} );

// H1 на странице один (заголовок записи): набранный в тексте вручную или горячими клавишами
// при сохранении становится H2. Выключить: add_filter('edtw_no_h1', '__return_false').
add_filter( 'wp_insert_post_data', function ( $data ) {
	if ( apply_filters( 'edtw_no_h1', true ) && in_array( $data['post_type'], array( 'post', 'page' ), true ) ) {
		$data['post_content'] = preg_replace( '#<(/?)h1(?=[\s>/])#i', '<$1h2', $data['post_content'] );
	}
	return $data;
} );
