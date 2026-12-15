<?php
/**
 * Plugin Name: Помощник редактора
 * Plugin URI:  https://github.com/zhekasystema/wp-editor-tweaks
 * Description: Мелкие удобства для редакции. Поле «описание для поиска», чистая вставка текста из Word, видео вставляется ссылкой, с экрана записи убрано лишнее. Заодно закрывает от поиска служебные страницы и список авторов.
 * Version: 1.2.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author:      Евгений Федь
 * Author URI:  https://zhekasystema.ru/uslugi/sayty/
 * License:     GPL-2.0-or-later
 */
defined( 'ABSPATH' ) || exit;

require __DIR__ . '/includes/settings.php';
require __DIR__ . '/includes/editor.php';
require __DIR__ . '/includes/video.php';
require __DIR__ . '/includes/paste.php';
require __DIR__ . '/includes/clean.php';
