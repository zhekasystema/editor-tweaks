<?php
/**
 * Plugin Name: Editor Tweaks — удобства редакции
 * Plugin URI:  https://github.com/zhekasystema/editor-tweaks
 * Description: Описание для поиска со счётчиком, видео по ссылке (YouTube, VK, Rutube), лишние блоки редактора скрыты, служебные страницы закрыты от поиска. Для классического редактора.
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
