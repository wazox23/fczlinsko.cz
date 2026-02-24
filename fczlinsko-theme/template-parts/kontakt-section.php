<?php
/**
 * Template Part: Kontakt
 */

$kontakt_label                = 'Kontakt';
$kontakt_title_text           = 'KONTAKTNÍ INFORMACE';
$kontakt_subtitle             = 'Máte dotazy k tréninků, přihláškám nebo spolupráci? Neváhejte nás kontaktovat.';
$kontakt_email                = 'fc.zlinsko@gmail.com';
$kontakt_telefon              = '+420 736 717 931';
$kontakt_adresa               = 'Zlínská 240, Kvítkovice, 765 02 Otrokovice';
$kontakt_ico                  = '46308792';
$kontakt_dic                  = 'CZ46308792';
$kontakt_ucet                 = 'KB Otrokovice, č.ú. 19-7015180237/0100';
$kontakt_provozni_reditel     = 'Rostislav Zálešák';
$kontakt_provozni_reditel_tel = '+420 736 717 931';
$kontakt_treninky             = 'Sportovní areál Trávníky, Po–Pá dle rozpisu kategorií';

if (function_exists('get_field')) {
    $kontakt_label                = get_field('kontakt_label', 'option') ?: $kontakt_label;
    $kontakt_title_text           = get_field('kontakt_title', 'option') ?: $kontakt_title_text;
    $kontakt_subtitle             = get_field('kontakt_subtitle', 'option') ?: $kontakt_subtitle;
    $kontakt_email                = get_field('kontakt_email', 'option') ?: $kontakt_email;
    $kontakt_telefon              = get_field('kontakt_telefon', 'option') ?: $kontakt_telefon;
    $kontakt_adresa               = get_field('kontakt_adresa', 'option') ?: $kontakt_adresa;
    $kontakt_ico                  = get_field('kontakt_ico', 'option') ?: $kontakt_ico;
    $kontakt_dic                  = get_field('kontakt_dic', 'option') ?: $kontakt_dic;
    $kontakt_ucet                 = get_field('kontakt_ucet', 'option') ?: $kontakt_ucet;
    $kontakt_provozni_reditel     = get_field('kontakt_provozni_reditel', 'option') ?: $kontakt_provozni_reditel;
    $kontakt_provozni_reditel_tel = get_field('kontakt_provozni_reditel_tel', 'option') ?: $kontakt_provozni_reditel_tel;
    $kontakt_treninky             = get_field('kontakt_treninky', 'option') ?: $kontakt_treninky;
}

$treneri_args = array(
    'post_type'      => 'trener',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
);
$treneri_query = new WP_Query($treneri_args);
?>

<section class="section" id="kontakt">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php echo esc_html($kontakt_label); ?></span>
            <h2><?php echo esc_html($kontakt_title_text); ?></h2>
            <p><?php echo esc_html($kontakt_subtitle); ?></p>
        </div>
        <div class="contact-grid reveal">
            <div class="contact-info">
                <h3>FC Zlínsko, spolek</h3>
                <div class="contact-item">
                    <div class="contact-icon">&#9993;</div>
                    <div>
                        <strong>E-mail</strong>
                        <span><?php echo esc_html($kontakt_email); ?></span>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">&#9742;</div>
                    <div>
                        <strong>Provozní ředitel</strong>
                        <span><?php echo esc_html($kontakt_provozni_reditel); ?> &ndash; <?php echo esc_html($kontakt_provozni_reditel_tel); ?></span>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">&#9873;</div>
                    <div>
                        <strong>Adresa</strong>
                        <span><?php echo esc_html($kontakt_adresa); ?></span>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">&#9202;</div>
                    <div>
                        <strong>Tréninky</strong>
                        <span><?php echo esc_html($kontakt_treninky); ?></span>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">&#9879;</div>
                    <div>
                        <strong>IČO</strong>
                        <span><?php echo esc_html($kontakt_ico); ?></span>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">&#9879;</div>
                    <div>
                        <strong>DIČ</strong>
                        <span><?php echo esc_html($kontakt_dic); ?></span>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">&#9879;</div>
                    <div>
                        <strong>Bankovní účet</strong>
                        <span><?php echo esc_html($kontakt_ucet); ?></span>
                    </div>
                </div>
            </div>
            <div>
                <?php if ($treneri_query->have_posts()) : ?>
                    <?php
                    $sef_treneri = array();
                    $kategorie_treneri = array();
                    while ($treneri_query->have_posts()) {
                        $treneri_query->the_post();
                        $kat = '';
                        $tel = '';
                        if (function_exists('get_field')) {
                            $kat = get_field('trener_kategorie');
                            $tel = get_field('trener_telefon');
                        }
                        $trener_data = array(
                            'name'      => get_the_title(),
                            'kategorie' => $kat,
                            'telefon'   => $tel,
                        );
                        if (stripos($kat, 'vedoucí') !== false || stripos($kat, 'šéf') !== false) {
                            $sef_treneri[] = $trener_data;
                        } else {
                            $kategorie_treneri[] = $trener_data;
                        }
                    }
                    wp_reset_postdata();
                    ?>

                    <?php if (!empty($sef_treneri)) : ?>
                        <div class="trainers-card">
                            <h3>Šéftrenér mládeže</h3>
                            <?php foreach ($sef_treneri as $trener) : ?>
                                <div class="trainer-row">
                                    <span class="trainer-category"><?php echo esc_html($trener['kategorie']); ?></span>
                                    <div class="trainer-name-contact">
                                        <strong><?php echo esc_html($trener['name']); ?></strong>
                                        <span><?php echo esc_html($trener['telefon']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($kategorie_treneri)) : ?>
                        <div class="trainers-card" <?php echo !empty($sef_treneri) ? 'style="margin-top: 24px;"' : ''; ?>>
                            <h3>Kontakty na trenéry kategorií</h3>
                            <?php foreach ($kategorie_treneri as $trener) : ?>
                                <div class="trainer-row">
                                    <span class="trainer-category"><?php echo esc_html($trener['kategorie']); ?></span>
                                    <div class="trainer-name-contact">
                                        <strong><?php echo esc_html($trener['name']); ?></strong>
                                        <span><?php echo esc_html($trener['telefon']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else : ?>
                    <div class="trainers-card">
                        <h3>Šéftrenér mládeže</h3>
                        <div class="trainer-row">
                            <span class="trainer-category">Vedoucí mládeže</span>
                            <div class="trainer-name-contact">
                                <strong>Rudolf Šebek</strong>
                                <span>+420 777 111 491</span>
                            </div>
                        </div>
                    </div>
                    <div class="trainers-card" style="margin-top: 24px;">
                        <h3>Kontakty na trenéry kategorií</h3>
                        <div class="trainer-row">
                            <span class="trainer-category">Přípravky (U9)</span>
                            <div class="trainer-name-contact">
                                <strong>Pavel Sajda</strong>
                                <span>+420 603 307 749</span>
                            </div>
                        </div>
                        <div class="trainer-row">
                            <span class="trainer-category">Přípravky (U9)</span>
                            <div class="trainer-name-contact">
                                <strong>Leoš Močička</strong>
                                <span>+420 732 460 744</span>
                            </div>
                        </div>
                        <div class="trainer-row">
                            <span class="trainer-category">Mladší žáci (U13)</span>
                            <div class="trainer-name-contact">
                                <strong>Jaroslav Šnajdar</strong>
                                <span>+420 603 907 079</span>
                            </div>
                        </div>
                        <div class="trainer-row">
                            <span class="trainer-category">Starší žáci (U15)</span>
                            <div class="trainer-name-contact">
                                <strong>Josef Juráň</strong>
                                <span>+420 721 276 639</span>
                            </div>
                        </div>
                        <div class="trainer-row">
                            <span class="trainer-category">Dorost (U19)</span>
                            <div class="trainer-name-contact">
                                <strong>Jaroslav Kuna</strong>
                                <span>+420 734 542 012</span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
