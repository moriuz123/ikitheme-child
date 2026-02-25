<?php

/**
 * Ikitheme Child Functions
 * 
 * @package ikitheme-child
 */

// Load parent theme stylesheet
add_action('wp_enqueue_scripts', 'ikitheme_child_assets');

function ikitheme_child_assets()
{

    // Load parent CSS
    wp_enqueue_style(
        'ikitheme-parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version')
    );

    // Load child CSS
    wp_enqueue_style(
        'ikitheme-child-style',
        get_stylesheet_uri(),
        array('ikitheme-parent-style'),
        wp_get_theme()->get('Version')
    );
}
