<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <header class="header">
        <div class="container">
            <nav>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-left',
                    'container'      => false,
                    'menu_class'     => 'nav-left',
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                    'fallback_cb'    => 'fczlinsko_fallback_menu_left',
                ));
                ?>
            </nav>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="header-logo">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.png'); ?>" alt="<?php bloginfo('name'); ?>">
            </a>
            <nav>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-right',
                    'container'      => false,
                    'menu_class'     => 'nav-right',
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                    'fallback_cb'    => 'fczlinsko_fallback_menu_right',
                ));
                ?>
            </nav>
            <button class="mobile-toggle" aria-label="Menu"><span></span><span></span><span></span></button>
        </div>
    </header>
<?php

/**
 * Fallback menus when no menu assigned
 */
function fczlinsko_fallback_menu_left() {
    echo '<ul class="nav-left">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Domů</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#novinky')) . '">Novinky</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#mladez')) . '">Mládež</a></li>';
    echo '</ul>';
}

function fczlinsko_fallback_menu_right() {
    echo '<ul class="nav-right">';
    echo '<li><a href="' . esc_url(home_url('/#klub')) . '">Klub</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#ubytovna')) . '">Ubytovna</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#partneri')) . '">Partneři</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#kontakt')) . '">Kontakt</a></li>';
    echo '</ul>';
}
