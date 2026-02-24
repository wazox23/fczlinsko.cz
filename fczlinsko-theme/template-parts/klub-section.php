<?php
/**
 * Template Part: O klubu
 */

$klub_label    = 'FC Zlínsko, spolek';
$klub_title    = 'O KLUBU';
$klub_subtitle = 'Fotbalová tradice od roku 1928';
$kontakt_adresa = 'Zlínská 240, 765 02 Otrokovice';
$kontakt_ico    = '46308792';
$kontakt_ucet   = 'KB Otrokovice, č.ú. 19-7015180237/0100';
$klub_barvy     = 'modrá a bílá';
$klub_stadion   = '1000 diváků (600 stání, 400 sezení)';
$vedeni_klubu   = array();
$klub_historie  = array();
$klub_kde_zrodilo_title    = 'Kde se to zrodilo?';
$klub_kde_zrodilo          = '';
$klub_kde_zrodilo_poznamka = 'První předseda: František Kojecký · Místopředseda: Rudolf Laciga';

if (function_exists('get_field')) {
    $klub_label    = get_field('klub_label', 'option') ?: $klub_label;
    $klub_title    = get_field('klub_title', 'option') ?: $klub_title;
    $klub_subtitle = get_field('klub_subtitle', 'option') ?: $klub_subtitle;
    $kontakt_adresa = get_field('kontakt_adresa', 'option') ?: $kontakt_adresa;
    $kontakt_ico    = get_field('kontakt_ico', 'option') ?: $kontakt_ico;
    $kontakt_ucet   = get_field('kontakt_ucet', 'option') ?: $kontakt_ucet;
    $klub_barvy     = get_field('klub_barvy', 'option') ?: $klub_barvy;
    $klub_stadion   = get_field('klub_stadion', 'option') ?: $klub_stadion;
    $vedeni_klubu   = get_field('vedeni_klubu', 'option');
    $klub_historie  = get_field('klub_historie', 'option');
    $klub_kde_zrodilo_title    = get_field('klub_kde_zrodilo_title', 'option') ?: $klub_kde_zrodilo_title;
    $klub_kde_zrodilo          = get_field('klub_kde_zrodilo', 'option');
    $klub_kde_zrodilo_poznamka = get_field('klub_kde_zrodilo_poznamka', 'option') ?: $klub_kde_zrodilo_poznamka;
}

// Default history
$default_historie = array(
    array('rok' => '1928', 'nazev' => 'SK Viktoria Kvítkovice', 'zvyraznit' => false),
    array('rok' => '1949', 'nazev' => 'Čs. stavební závody Gottwaldov / Tatran Gottwaldov', 'zvyraznit' => false),
    array('rok' => '1958', 'nazev' => 'TJ Sokol Kvítkovice', 'zvyraznit' => false),
    array('rok' => '1961', 'nazev' => 'Moravan Kvítkovice / Moravan Otrokovice', 'zvyraznit' => false),
    array('rok' => '1993', 'nazev' => 'FC Viktoria Otrokovice', 'zvyraznit' => false),
    array('rok' => '2016', 'nazev' => 'FC Viktoria Otrokovice, spolek', 'zvyraznit' => false),
    array('rok' => '2022', 'nazev' => 'SK Kvítkovice, spolek', 'zvyraznit' => false),
    array('rok' => '2023', 'nazev' => 'FC Zlínsko, spolek', 'zvyraznit' => true),
);

if (!$klub_historie || !is_array($klub_historie)) {
    $klub_historie = $default_historie;
}

$default_kde_zrodilo = 'Vše začalo v hospodě u Lacigů, kde se scházeli kvítkovičtí občané. A tak se v letech 1928–1929 zrodila myšlenka založit fotbalový klub. Sportovní život začal hned v roce 1929 zařazením do IV. třídy Hanácké župy fotbalové. Viktorka brzy slavila úspěchy — vítězství nad SK Hodonín 3:2, SK Přerov B 3:0 či AC Sl. Slavií Uh. Hradiště 6:1. Fotbalové kořeny v Kvítkovicích sílily a brzy bylo založeno i druhé mužstvo a dorost.';

if (!$klub_kde_zrodilo) {
    $klub_kde_zrodilo = $default_kde_zrodilo;
}
?>

<section class="section section-dark" id="klub">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php echo esc_html($klub_label); ?></span>
            <h2><?php echo esc_html($klub_title); ?></h2>
            <p><?php echo esc_html($klub_subtitle); ?></p>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: start;">
            <!-- Levý sloupec: info o klubu -->
            <div>
                <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius); padding: 28px; margin-bottom: 24px;">
                    <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 1.5rem; letter-spacing: 1px; color: var(--accent); margin-bottom: 16px;">Základní údaje</h3>
                    <div style="display: grid; grid-template-columns: auto 1fr; gap: 8px 16px; font-size: 0.9rem; line-height: 1.8;">
                        <span style="color: rgba(255,255,255,0.5);">Adresa:</span><span><?php echo esc_html($kontakt_adresa); ?></span>
                        <span style="color: rgba(255,255,255,0.5);">IČO:</span><span><?php echo esc_html($kontakt_ico); ?></span>
                        <span style="color: rgba(255,255,255,0.5);">Bank. spoj.:</span><span><?php echo esc_html($kontakt_ucet); ?></span>
                        <span style="color: rgba(255,255,255,0.5);">Barvy:</span><span><?php echo esc_html($klub_barvy); ?></span>
                        <span style="color: rgba(255,255,255,0.5);">Stadion:</span><span><?php echo esc_html($klub_stadion); ?></span>
                    </div>
                </div>
                <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius); padding: 28px;">
                    <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 1.5rem; letter-spacing: 1px; color: var(--accent); margin-bottom: 16px;">Vedení klubu</h3>
                    <div style="display: grid; grid-template-columns: auto 1fr; gap: 8px 16px; font-size: 0.9rem; line-height: 1.8;">
                        <?php if ($vedeni_klubu && is_array($vedeni_klubu)) : ?>
                            <?php foreach ($vedeni_klubu as $clen) : ?>
                                <span style="color: rgba(255,255,255,0.5);"><?php echo esc_html($clen['funkce']); ?>:</span>
                                <span><?php echo esc_html($clen['jmeno']); ?><?php echo $clen['kontakt'] ? ', ' . esc_html($clen['kontakt']) : ''; ?></span>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <span style="color: rgba(255,255,255,0.5);">Předseda:</span><span>Tomáš Macek</span>
                            <span style="color: rgba(255,255,255,0.5);">Provozní ředitel:</span><span>Ing. Rostislav Zálešák, tel. 736 717 931</span>
                            <span style="color: rgba(255,255,255,0.5);">Sekretář:</span><span>Jakub Macek, tel. 734 588 714</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Pravý sloupec: historie -->
            <div>
                <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius); padding: 28px; margin-bottom: 24px;">
                    <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 1.5rem; letter-spacing: 1px; color: var(--accent); margin-bottom: 16px;">Historie klubu</h3>
                    <div style="font-size: 0.85rem; line-height: 1.9; color: rgba(255,255,255,0.75);">
                        <?php foreach ($klub_historie as $item) : ?>
                            <div style="display: flex; gap: 12px; align-items: baseline; padding: 4px 0;">
                                <span style="color: var(--accent); font-weight: 700; white-space: nowrap;"><?php echo esc_html($item['rok']); ?></span>
                                <span<?php echo !empty($item['zvyraznit']) ? ' style="color: white; font-weight: 600;"' : ''; ?>><?php echo esc_html($item['nazev']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius); padding: 28px;">
                    <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 1.5rem; letter-spacing: 1px; color: var(--accent); margin-bottom: 16px;"><?php echo esc_html($klub_kde_zrodilo_title); ?></h3>
                    <div style="font-size: 0.875rem; line-height: 1.8; color: rgba(255,255,255,0.7);">
                        <?php echo wp_kses_post($klub_kde_zrodilo); ?>
                    </div>
                    <?php if ($klub_kde_zrodilo_poznamka) : ?>
                        <p style="font-size: 0.8rem; color: rgba(255,255,255,0.45); margin-top: 12px;"><?php echo esc_html($klub_kde_zrodilo_poznamka); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
