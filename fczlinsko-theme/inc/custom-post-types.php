<?php
/**
 * Custom Post Types & Taxonomy Registration
 */

function fczlinsko_register_post_types() {

    // 1. Novinka (novinky/články)
    register_post_type('novinka', array(
        'labels' => array(
            'name'               => 'Novinky',
            'singular_name'      => 'Novinka',
            'add_new'            => 'Přidat novinku',
            'add_new_item'       => 'Přidat novou novinku',
            'edit_item'          => 'Upravit novinku',
            'new_item'           => 'Nová novinka',
            'view_item'          => 'Zobrazit novinku',
            'search_items'       => 'Hledat novinky',
            'not_found'          => 'Žádné novinky nenalezeny',
            'not_found_in_trash' => 'Žádné novinky v koši',
            'menu_name'          => 'Novinky',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'novinky'),
        'menu_icon'    => 'dashicons-megaphone',
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));

    // Taxonomy: novinka_kategorie
    register_taxonomy('novinka_kategorie', 'novinka', array(
        'labels' => array(
            'name'              => 'Kategorie novinek',
            'singular_name'     => 'Kategorie novinky',
            'search_items'      => 'Hledat kategorie',
            'all_items'         => 'Všechny kategorie',
            'edit_item'         => 'Upravit kategorii',
            'update_item'       => 'Aktualizovat kategorii',
            'add_new_item'      => 'Přidat novou kategorii',
            'new_item_name'     => 'Nový název kategorie',
            'menu_name'         => 'Kategorie',
        ),
        'hierarchical' => true,
        'rewrite'      => array('slug' => 'kategorie-novinek'),
        'show_in_rest' => true,
    ));

    // 2. Tým (mládežnické týmy)
    register_post_type('tym', array(
        'labels' => array(
            'name'               => 'Týmy',
            'singular_name'      => 'Tým',
            'add_new'            => 'Přidat tým',
            'add_new_item'       => 'Přidat nový tým',
            'edit_item'          => 'Upravit tým',
            'new_item'           => 'Nový tým',
            'view_item'          => 'Zobrazit tým',
            'search_items'       => 'Hledat týmy',
            'not_found'          => 'Žádné týmy nenalezeny',
            'not_found_in_trash' => 'Žádné týmy v koši',
            'menu_name'          => 'Týmy',
        ),
        'public'       => true,
        'has_archive'  => false,
        'rewrite'      => array('slug' => 'tymy'),
        'menu_icon'    => 'dashicons-groups',
        'supports'     => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    ));

    // 3. Partner
    register_post_type('partner', array(
        'labels' => array(
            'name'               => 'Partneři',
            'singular_name'      => 'Partner',
            'add_new'            => 'Přidat partnera',
            'add_new_item'       => 'Přidat nového partnera',
            'edit_item'          => 'Upravit partnera',
            'new_item'           => 'Nový partner',
            'view_item'          => 'Zobrazit partnera',
            'search_items'       => 'Hledat partnery',
            'not_found'          => 'Žádní partneři nenalezeni',
            'not_found_in_trash' => 'Žádní partneři v koši',
            'menu_name'          => 'Partneři',
        ),
        'public'       => true,
        'has_archive'  => false,
        'rewrite'      => array('slug' => 'partneri'),
        'menu_icon'    => 'dashicons-building',
        'supports'     => array('title', 'thumbnail'),
        'show_in_rest' => true,
    ));

    // 4. Trenér
    register_post_type('trener', array(
        'labels' => array(
            'name'               => 'Trenéři',
            'singular_name'      => 'Trenér',
            'add_new'            => 'Přidat trenéra',
            'add_new_item'       => 'Přidat nového trenéra',
            'edit_item'          => 'Upravit trenéra',
            'new_item'           => 'Nový trenér',
            'view_item'          => 'Zobrazit trenéra',
            'search_items'       => 'Hledat trenéry',
            'not_found'          => 'Žádní trenéři nenalezeni',
            'not_found_in_trash' => 'Žádní trenéři v koši',
            'menu_name'          => 'Trenéři',
        ),
        'public'       => true,
        'has_archive'  => false,
        'rewrite'      => array('slug' => 'treneri'),
        'menu_icon'    => 'dashicons-businessman',
        'supports'     => array('title', 'thumbnail'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'fczlinsko_register_post_types');
