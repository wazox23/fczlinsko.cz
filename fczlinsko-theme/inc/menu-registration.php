<?php
/**
 * Menu Locations Registration
 */

function fczlinsko_register_menus() {
    register_nav_menus(array(
        'primary-left'      => 'Hlavní navigace – levá (Domů, Novinky, Mládež)',
        'primary-right'     => 'Hlavní navigace – pravá (Klub, Ubytovna, Partneři, Kontakt)',
        'footer-navigation' => 'Patička – navigace',
        'footer-categories' => 'Patička – kategorie',
    ));
}
add_action('init', 'fczlinsko_register_menus');
