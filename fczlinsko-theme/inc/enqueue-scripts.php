<?php
/**
 * Enqueue Styles & Scripts
 */

function fczlinsko_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'fczlinsko-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Bebas+Neue&display=swap',
        array(),
        null
    );

    // Main CSS
    wp_enqueue_style(
        'fczlinsko-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('fczlinsko-google-fonts'),
        '1.0.0'
    );

    // Main JS
    wp_enqueue_script(
        'fczlinsko-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'fczlinsko_enqueue_assets');
