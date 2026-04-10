<?php
/**
 * Astra Auto — дочерняя тема для ниши «Автозапчасти»
 */

function astra_auto_enqueue_styles() {
    // Подключаем стили родительской темы (Astra)
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    
    // Подключаем свои доработки (если будут)
    wp_enqueue_style('astra-auto-style', get_stylesheet_uri(), array('parent-style'), '1.0');
}
add_action('wp_enqueue_scripts', 'astra_auto_enqueue_styles');