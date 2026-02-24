<?php
/**
 * FC Zlínsko Theme Functions
 */

// Includes
require_once get_template_directory() . '/inc/custom-post-types.php';
require_once get_template_directory() . '/inc/acf-fields.php';
require_once get_template_directory() . '/inc/menu-registration.php';
require_once get_template_directory() . '/inc/enqueue-scripts.php';

/**
 * Theme Setup
 */
function fczlinsko_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    // Custom image sizes
    add_image_size('hero-carousel', 800, 500, true);
    add_image_size('news-card', 600, 400, true);
    add_image_size('category-card', 500, 350, true);
    add_image_size('gallery-large', 800, 600, true);
    add_image_size('gallery-thumb', 400, 300, true);
    add_image_size('partner-logo', 300, 150, false);
}
add_action('after_setup_theme', 'fczlinsko_setup');
