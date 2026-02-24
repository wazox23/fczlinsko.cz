<?php
/**
 * ACF Field Groups - Programmatic Registration
 */

if (!function_exists('acf_add_local_field_group')) {
    return;
}

/**
 * Register ACF Options Page
 */
function fczlinsko_acf_options_page() {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(array(
            'page_title' => 'Nastavení webu',
            'menu_title' => 'Nastavení webu',
            'menu_slug'  => 'nastaveni-webu',
            'capability' => 'edit_posts',
            'icon_url'   => 'dashicons-admin-settings',
            'position'   => 2,
        ));
    }
}
add_action('acf/init', 'fczlinsko_acf_options_page');

/**
 * Register all ACF Field Groups
 */
function fczlinsko_acf_fields() {

    // ===== CPT: Novinka =====
    acf_add_local_field_group(array(
        'key'      => 'group_novinka',
        'title'    => 'Nastavení novinky',
        'fields'   => array(
            array(
                'key'   => 'field_novinka_datum',
                'label' => 'Datum',
                'name'  => 'novinka_datum',
                'type'  => 'text',
                'instructions' => 'Formátovaný datum (např. "16. února 2026" nebo "Léto 2026")',
            ),
            array(
                'key'   => 'field_novinka_kratky_popis',
                'label' => 'Krátký popis',
                'name'  => 'novinka_kratky_popis',
                'type'  => 'textarea',
                'rows'  => 2,
                'instructions' => 'Krátký popis pro kartu novinky (max 2 věty)',
            ),
            array(
                'key'           => 'field_novinka_hero',
                'label'         => 'Zobrazit v hero carousel',
                'name'          => 'novinka_hero',
                'type'          => 'true_false',
                'default_value' => 0,
                'ui'            => 1,
                'instructions'  => 'Zobrazit tuto novinku v hero carousel na hlavní stránce',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'novinka',
                ),
            ),
        ),
    ));

    // ===== CPT: Tým =====
    acf_add_local_field_group(array(
        'key'      => 'group_tym',
        'title'    => 'Nastavení týmu',
        'fields'   => array(
            array(
                'key'   => 'field_tym_vekova_kategorie',
                'label' => 'Věková kategorie',
                'name'  => 'tym_vekova_kategorie',
                'type'  => 'text',
                'instructions' => 'Např. U9, U13, U15, U19',
            ),
            array(
                'key'   => 'field_tym_kratky_popis',
                'label' => 'Krátký popis',
                'name'  => 'tym_kratky_popis',
                'type'  => 'textarea',
                'rows'  => 3,
            ),
            array(
                'key'           => 'field_tym_treneri',
                'label'         => 'Trenéři',
                'name'          => 'tym_treneri',
                'type'          => 'relationship',
                'post_type'     => array('trener'),
                'return_format' => 'object',
                'instructions'  => 'Vyberte trenéry tohoto týmu',
            ),
            array(
                'key'           => 'field_tym_poradi',
                'label'         => 'Pořadí zobrazení',
                'name'          => 'tym_poradi',
                'type'          => 'number',
                'default_value' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'tym',
                ),
            ),
        ),
    ));

    // ===== CPT: Partner =====
    acf_add_local_field_group(array(
        'key'      => 'group_partner',
        'title'    => 'Nastavení partnera',
        'fields'   => array(
            array(
                'key'           => 'field_partner_logo',
                'label'         => 'Logo partnera',
                'name'          => 'partner_logo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ),
            array(
                'key'   => 'field_partner_url',
                'label' => 'URL webu',
                'name'  => 'partner_url',
                'type'  => 'url',
            ),
            array(
                'key'           => 'field_partner_poradi',
                'label'         => 'Pořadí zobrazení',
                'name'          => 'partner_poradi',
                'type'          => 'number',
                'default_value' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'partner',
                ),
            ),
        ),
    ));

    // ===== CPT: Trenér =====
    acf_add_local_field_group(array(
        'key'      => 'group_trener',
        'title'    => 'Kontaktní údaje trenéra',
        'fields'   => array(
            array(
                'key'   => 'field_trener_telefon',
                'label' => 'Telefon',
                'name'  => 'trener_telefon',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_trener_email',
                'label' => 'E-mail',
                'name'  => 'trener_email',
                'type'  => 'email',
            ),
            array(
                'key'   => 'field_trener_kategorie',
                'label' => 'Kategorie',
                'name'  => 'trener_kategorie',
                'type'  => 'text',
                'instructions' => 'Např. Přípravky (U9), Mladší žáci (U13) atd.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'trener',
                ),
            ),
        ),
    ));

    // ===== OPTIONS PAGE: Nastavení webu =====
    acf_add_local_field_group(array(
        'key'      => 'group_nastaveni_webu',
        'title'    => 'Nastavení webu',
        'fields'   => array(

            // ── Hero sekce ──
            array(
                'key'   => 'field_hero_tab',
                'label' => 'Hero sekce',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_hero_title',
                'label'         => 'Hlavní nadpis',
                'name'          => 'hero_title',
                'type'          => 'text',
                'default_value' => 'FC ZLÍNSKO',
            ),
            array(
                'key'           => 'field_hero_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'hero_subtitle',
                'type'          => 'textarea',
                'rows'          => 2,
                'default_value' => 'Oficiální stránky fotbalového klubu. Rozvíjíme mládežnický fotbal a budujeme komunitu ve Zlínském kraji.',
            ),
            array(
                'key'           => 'field_hero_btn1_text',
                'label'         => 'Tlačítko 1 - text',
                'name'          => 'hero_btn1_text',
                'type'          => 'text',
                'default_value' => 'Mládežnické týmy',
            ),
            array(
                'key'           => 'field_hero_btn1_link',
                'label'         => 'Tlačítko 1 - odkaz',
                'name'          => 'hero_btn1_link',
                'type'          => 'text',
                'default_value' => '#mladez',
            ),
            array(
                'key'           => 'field_hero_btn2_text',
                'label'         => 'Tlačítko 2 - text',
                'name'          => 'hero_btn2_text',
                'type'          => 'text',
                'default_value' => 'Kontakt',
            ),
            array(
                'key'           => 'field_hero_btn2_link',
                'label'         => 'Tlačítko 2 - odkaz',
                'name'          => 'hero_btn2_link',
                'type'          => 'text',
                'default_value' => '#kontakt',
            ),

            // ── Sekce: Novinky ──
            array(
                'key'   => 'field_sekce_novinky_tab',
                'label' => 'Sekce Novinky',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_novinky_label',
                'label'         => 'Štítek',
                'name'          => 'novinky_label',
                'type'          => 'text',
                'default_value' => 'Aktuálně',
            ),
            array(
                'key'           => 'field_novinky_title',
                'label'         => 'Nadpis',
                'name'          => 'novinky_title',
                'type'          => 'text',
                'default_value' => 'NOVINKY Z KLUBU',
            ),
            array(
                'key'           => 'field_novinky_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'novinky_subtitle',
                'type'          => 'text',
                'default_value' => 'Nejnovější zprávy a události z FC Zlínsko',
            ),

            // ── Sekce: Mládež ──
            array(
                'key'   => 'field_sekce_mladez_tab',
                'label' => 'Sekce Mládež',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_mladez_label',
                'label'         => 'Štítek',
                'name'          => 'mladez_label',
                'type'          => 'text',
                'default_value' => 'Mládežnická akademie',
            ),
            array(
                'key'           => 'field_mladez_title',
                'label'         => 'Nadpis',
                'name'          => 'mladez_title',
                'type'          => 'text',
                'default_value' => 'NAŠE TÝMY',
            ),
            array(
                'key'           => 'field_mladez_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'mladez_subtitle',
                'type'          => 'text',
                'default_value' => 'Věnujeme se rozvoji mladých fotbalistů ve všech věkových kategoriích',
            ),

            // ── Sekce: Ubytovna ──
            array(
                'key'   => 'field_ubytovna_tab',
                'label' => 'Sekce Ubytovna',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_ubytovna_label',
                'label'         => 'Štítek',
                'name'          => 'ubytovna_label',
                'type'          => 'text',
                'default_value' => 'Ubytování',
            ),
            array(
                'key'           => 'field_ubytovna_title',
                'label'         => 'Nadpis',
                'name'          => 'ubytovna_title',
                'type'          => 'text',
                'default_value' => 'KLUBOVÁ UBYTOVNA',
            ),
            array(
                'key'           => 'field_ubytovna_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'ubytovna_subtitle',
                'type'          => 'text',
                'default_value' => 'Komfortní ubytování přímo u sportovního areálu',
            ),
            array(
                'key'           => 'field_ubytovna_popis',
                'label'         => 'Popis',
                'name'          => 'ubytovna_popis',
                'type'          => 'textarea',
                'rows'          => 3,
                'default_value' => 'Nově zrekonstruovaná ubytovna přímo u sportovního areálu. Ideální pro sportovní týmy, soustředění i individuální hosty. Pouze 50 metrů od hřiště.',
            ),
            array(
                'key'           => 'field_ubytovna_telefon',
                'label'         => 'Telefon',
                'name'          => 'ubytovna_telefon',
                'type'          => 'text',
                'default_value' => '736 717 931',
            ),
            array(
                'key'           => 'field_ubytovna_adresa',
                'label'         => 'Adresa',
                'name'          => 'ubytovna_adresa',
                'type'          => 'text',
                'default_value' => 'Zlínská 240, Otrokovice',
            ),
            array(
                'key'    => 'field_ubytovna_features',
                'label'  => 'Vybavení ubytovny',
                'name'   => 'ubytovna_features',
                'type'   => 'repeater',
                'layout' => 'table',
                'instructions' => 'Jednotlivé položky vybavení (např. Pokoje, WiFi, Parkování)',
                'sub_fields' => array(
                    array(
                        'key'     => 'field_ubytovna_feature_icon',
                        'label'   => 'Ikona',
                        'name'    => 'icon',
                        'type'    => 'select',
                        'choices' => array(
                            'bed'      => 'Pokoje',
                            'parking'  => 'Parkování',
                            'wifi'     => 'WiFi',
                            'kitchen'  => 'Kuchyňka',
                            'shower'   => 'Sprchy',
                            'laundry'  => 'Prádelna',
                        ),
                    ),
                    array(
                        'key'   => 'field_ubytovna_feature_label',
                        'label' => 'Popis',
                        'name'  => 'label',
                        'type'  => 'text',
                    ),
                ),
            ),
            array(
                'key'           => 'field_ubytovna_foto_1',
                'label'         => 'Foto 1',
                'name'          => 'ubytovna_foto_1',
                'type'          => 'image',
                'return_format' => 'array',
            ),
            array(
                'key'           => 'field_ubytovna_foto_2',
                'label'         => 'Foto 2',
                'name'          => 'ubytovna_foto_2',
                'type'          => 'image',
                'return_format' => 'array',
            ),

            // ── Sekce: Galerie ──
            array(
                'key'   => 'field_galerie_tab',
                'label' => 'Sekce Galerie',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_galerie_label',
                'label'         => 'Štítek',
                'name'          => 'galerie_label',
                'type'          => 'text',
                'default_value' => 'Fotogalerie',
            ),
            array(
                'key'           => 'field_galerie_title',
                'label'         => 'Nadpis',
                'name'          => 'galerie_title',
                'type'          => 'text',
                'default_value' => 'MOMENTY ZE SEZÓNY',
            ),
            array(
                'key'           => 'field_galerie_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'galerie_subtitle',
                'type'          => 'text',
                'default_value' => 'Nejlepší okamžiky z tréninků, zápasů a klubových akcí',
            ),
            array(
                'key'           => 'field_galerie',
                'label'         => 'Fotky',
                'name'          => 'galerie',
                'type'          => 'gallery',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'min'           => 0,
                'max'           => 10,
                'instructions'  => 'Přidejte fotky pro galerii (první bude velká)',
            ),

            // ── Sekce: O klubu ──
            array(
                'key'   => 'field_klub_tab',
                'label' => 'Sekce O klubu',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_klub_label',
                'label'         => 'Štítek',
                'name'          => 'klub_label',
                'type'          => 'text',
                'default_value' => 'FC Zlínsko, spolek',
            ),
            array(
                'key'           => 'field_klub_title',
                'label'         => 'Nadpis',
                'name'          => 'klub_title',
                'type'          => 'text',
                'default_value' => 'O KLUBU',
            ),
            array(
                'key'           => 'field_klub_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'klub_subtitle',
                'type'          => 'text',
                'default_value' => 'Fotbalová tradice od roku 1928',
            ),
            array(
                'key'           => 'field_klub_barvy',
                'label'         => 'Barvy klubu',
                'name'          => 'klub_barvy',
                'type'          => 'text',
                'default_value' => 'modrá a bílá',
            ),
            array(
                'key'           => 'field_klub_stadion',
                'label'         => 'Stadion',
                'name'          => 'klub_stadion',
                'type'          => 'text',
                'default_value' => '1000 diváků (600 stání, 400 sezení)',
            ),
            array(
                'key'    => 'field_klub_historie',
                'label'  => 'Historie klubu',
                'name'   => 'klub_historie',
                'type'   => 'repeater',
                'layout' => 'table',
                'instructions' => 'Časová osa historie klubu',
                'sub_fields' => array(
                    array(
                        'key'   => 'field_klub_historie_rok',
                        'label' => 'Rok',
                        'name'  => 'rok',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_klub_historie_nazev',
                        'label' => 'Název',
                        'name'  => 'nazev',
                        'type'  => 'text',
                    ),
                    array(
                        'key'           => 'field_klub_historie_zvyraznit',
                        'label'         => 'Zvýraznit',
                        'name'          => 'zvyraznit',
                        'type'          => 'true_false',
                        'ui'            => 1,
                        'default_value' => 0,
                        'instructions'  => 'Zvýraznit tento řádek (aktuální název)',
                    ),
                ),
            ),
            array(
                'key'           => 'field_klub_kde_zrodilo_title',
                'label'         => 'Kde se to zrodilo - nadpis',
                'name'          => 'klub_kde_zrodilo_title',
                'type'          => 'text',
                'default_value' => 'Kde se to zrodilo?',
            ),
            array(
                'key'           => 'field_klub_kde_zrodilo',
                'label'         => 'Kde se to zrodilo - text',
                'name'          => 'klub_kde_zrodilo',
                'type'          => 'wysiwyg',
                'toolbar'       => 'basic',
                'media_upload'  => 0,
                'default_value' => 'Vše začalo v hospodě u Lacigů, kde se scházeli kvítkovičtí občané. A tak se v letech 1928–1929 zrodila myšlenka založit fotbalový klub.',
            ),
            array(
                'key'           => 'field_klub_kde_zrodilo_poznamka',
                'label'         => 'Kde se to zrodilo - poznámka',
                'name'          => 'klub_kde_zrodilo_poznamka',
                'type'          => 'text',
                'default_value' => 'První předseda: František Kojecký · Místopředseda: Rudolf Laciga',
            ),

            // ── Sekce: Partneři ──
            array(
                'key'   => 'field_sekce_partneri_tab',
                'label' => 'Sekce Partneři',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_partneri_label',
                'label'         => 'Štítek',
                'name'          => 'partneri_label',
                'type'          => 'text',
                'default_value' => 'Spolupráce',
            ),
            array(
                'key'           => 'field_partneri_title',
                'label'         => 'Nadpis',
                'name'          => 'partneri_title',
                'type'          => 'text',
                'default_value' => 'PARTNEŘI KLUBU',
            ),
            array(
                'key'           => 'field_partneri_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'partneri_subtitle',
                'type'          => 'text',
                'default_value' => 'Děkujeme všem partnerům za podporu mládežnického fotbalu',
            ),

            // ── Sekce: Kontakt ──
            array(
                'key'   => 'field_kontakt_tab',
                'label' => 'Sekce Kontakt',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_kontakt_label',
                'label'         => 'Štítek',
                'name'          => 'kontakt_label',
                'type'          => 'text',
                'default_value' => 'Kontakt',
            ),
            array(
                'key'           => 'field_kontakt_title',
                'label'         => 'Nadpis',
                'name'          => 'kontakt_title',
                'type'          => 'text',
                'default_value' => 'KONTAKTNÍ INFORMACE',
            ),
            array(
                'key'           => 'field_kontakt_subtitle',
                'label'         => 'Podtitul',
                'name'          => 'kontakt_subtitle',
                'type'          => 'text',
                'default_value' => 'Máte dotazy k tréninků, přihláškám nebo spolupráci? Neváhejte nás kontaktovat.',
            ),
            array(
                'key'           => 'field_kontakt_email',
                'label'         => 'E-mail',
                'name'          => 'kontakt_email',
                'type'          => 'email',
                'default_value' => 'fc.zlinsko@gmail.com',
            ),
            array(
                'key'           => 'field_kontakt_telefon',
                'label'         => 'Telefon',
                'name'          => 'kontakt_telefon',
                'type'          => 'text',
                'default_value' => '+420 736 717 931',
            ),
            array(
                'key'           => 'field_kontakt_adresa',
                'label'         => 'Adresa',
                'name'          => 'kontakt_adresa',
                'type'          => 'text',
                'default_value' => 'Zlínská 240, Kvítkovice, 765 02 Otrokovice',
            ),
            array(
                'key'           => 'field_kontakt_ico',
                'label'         => 'IČO',
                'name'          => 'kontakt_ico',
                'type'          => 'text',
                'default_value' => '46308792',
            ),
            array(
                'key'           => 'field_kontakt_dic',
                'label'         => 'DIČ',
                'name'          => 'kontakt_dic',
                'type'          => 'text',
                'default_value' => 'CZ46308792',
            ),
            array(
                'key'           => 'field_kontakt_ucet',
                'label'         => 'Bankovní účet',
                'name'          => 'kontakt_ucet',
                'type'          => 'text',
                'default_value' => 'KB Otrokovice, č.ú. 19-7015180237/0100',
            ),
            array(
                'key'           => 'field_kontakt_provozni_reditel',
                'label'         => 'Provozní ředitel',
                'name'          => 'kontakt_provozni_reditel',
                'type'          => 'text',
                'default_value' => 'Rostislav Zálešák',
            ),
            array(
                'key'           => 'field_kontakt_provozni_reditel_tel',
                'label'         => 'Telefon provozního ředitele',
                'name'          => 'kontakt_provozni_reditel_tel',
                'type'          => 'text',
                'default_value' => '+420 736 717 931',
            ),
            array(
                'key'           => 'field_kontakt_treninky',
                'label'         => 'Info o trénincích',
                'name'          => 'kontakt_treninky',
                'type'          => 'text',
                'default_value' => 'Sportovní areál Trávníky, Po–Pá dle rozpisu kategorií',
            ),

            // ── Statistiky ──
            array(
                'key'   => 'field_stats_tab',
                'label' => 'Statistiky',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_stat_1_number',
                'label'         => 'Statistika 1 - číslo',
                'name'          => 'stat_1_number',
                'type'          => 'text',
                'default_value' => '120+',
            ),
            array(
                'key'           => 'field_stat_1_label',
                'label'         => 'Statistika 1 - popis',
                'name'          => 'stat_1_label',
                'type'          => 'text',
                'default_value' => 'Aktivních hráčů',
            ),
            array(
                'key'           => 'field_stat_2_number',
                'label'         => 'Statistika 2 - číslo',
                'name'          => 'stat_2_number',
                'type'          => 'text',
                'default_value' => '8',
            ),
            array(
                'key'           => 'field_stat_2_label',
                'label'         => 'Statistika 2 - popis',
                'name'          => 'stat_2_label',
                'type'          => 'text',
                'default_value' => 'Týmů mládeže',
            ),
            array(
                'key'           => 'field_stat_3_number',
                'label'         => 'Statistika 3 - číslo',
                'name'          => 'stat_3_number',
                'type'          => 'text',
                'default_value' => '15+',
            ),
            array(
                'key'           => 'field_stat_3_label',
                'label'         => 'Statistika 3 - popis',
                'name'          => 'stat_3_label',
                'type'          => 'text',
                'default_value' => 'Let tradice',
            ),
            array(
                'key'           => 'field_stat_4_number',
                'label'         => 'Statistika 4 - číslo',
                'name'          => 'stat_4_number',
                'type'          => 'text',
                'default_value' => '50+',
            ),
            array(
                'key'           => 'field_stat_4_label',
                'label'         => 'Statistika 4 - popis',
                'name'          => 'stat_4_label',
                'type'          => 'text',
                'default_value' => 'Turnajů ročně',
            ),

            // ── Vedení klubu ──
            array(
                'key'   => 'field_vedeni_tab',
                'label' => 'Vedení klubu',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'    => 'field_vedeni_klubu',
                'label'  => 'Vedení klubu',
                'name'   => 'vedeni_klubu',
                'type'   => 'repeater',
                'layout' => 'table',
                'sub_fields' => array(
                    array(
                        'key'   => 'field_vedeni_funkce',
                        'label' => 'Funkce',
                        'name'  => 'funkce',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_vedeni_jmeno',
                        'label' => 'Jméno',
                        'name'  => 'jmeno',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_vedeni_kontakt',
                        'label' => 'Kontakt',
                        'name'  => 'kontakt',
                        'type'  => 'text',
                    ),
                ),
            ),

            // ── Footer ──
            array(
                'key'   => 'field_footer_tab',
                'label' => 'Footer',
                'name'  => '',
                'type'  => 'tab',
            ),
            array(
                'key'           => 'field_footer_popis',
                'label'         => 'Popis v patičce',
                'name'          => 'footer_popis',
                'type'          => 'textarea',
                'rows'          => 2,
                'default_value' => 'Fotbalový klub zaměřený na rozvoj mládežnického fotbalu.',
            ),
            array(
                'key'           => 'field_footer_copyright',
                'label'         => 'Copyright text',
                'name'          => 'footer_copyright',
                'type'          => 'text',
                'default_value' => 'FC Zlínsko. Všechna práva vyhrazena.',
            ),
            array(
                'key'           => 'field_footer_note',
                'label'         => 'Poznámka (pravá strana)',
                'name'          => 'footer_note',
                'type'          => 'text',
                'default_value' => 'Redesign návrh',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'options_page',
                    'operator' => '==',
                    'value'    => 'nastaveni-webu',
                ),
            ),
        ),
    ));
}
add_action('acf/init', 'fczlinsko_acf_fields');
