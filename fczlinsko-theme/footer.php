    <?php get_template_part('template-parts/stats-bar'); ?>

    <?php
    $footer_popis     = 'Fotbalový klub zaměřený na rozvoj mládežnického fotbalu.';
    $footer_copyright = 'FC Zlínsko. Všechna práva vyhrazena.';
    $footer_note      = 'Redesign návrh';
    $kontakt_adresa   = '';
    $kontakt_email    = '';

    if (function_exists('get_field')) {
        $footer_popis     = get_field('footer_popis', 'option') ?: $footer_popis;
        $footer_copyright = get_field('footer_copyright', 'option') ?: $footer_copyright;
        $footer_note      = get_field('footer_note', 'option') ?: $footer_note;
        $kontakt_adresa   = get_field('kontakt_adresa', 'option');
        $kontakt_email    = get_field('kontakt_email', 'option');
    }
    ?>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.png'); ?>" alt="<?php bloginfo('name'); ?> logo">
                        FC ZLÍNSKO
                    </a>
                    <p>
                        <?php echo esc_html($footer_popis); ?>
                        <?php if ($kontakt_adresa) echo ' ' . esc_html($kontakt_adresa) . '.'; ?>
                        <?php if ($kontakt_email) echo ' E-mail: ' . esc_html($kontakt_email); ?>
                    </p>
                </div>
                <div>
                    <h4>Navigace</h4>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer-navigation',
                        'container'      => false,
                        'menu_class'     => 'footer-links',
                        'fallback_cb'    => 'fczlinsko_fallback_footer_nav',
                    ));
                    ?>
                </div>
                <div>
                    <h4>Kategorie</h4>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer-categories',
                        'container'      => false,
                        'menu_class'     => 'footer-links',
                        'fallback_cb'    => 'fczlinsko_fallback_footer_categories',
                    ));
                    ?>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; <?php echo date('Y'); ?> <?php echo esc_html($footer_copyright); ?></span>
                <?php if ($footer_note) : ?>
                    <span><?php echo esc_html($footer_note); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </footer>

<?php wp_footer(); ?>
</body>
</html>
<?php

function fczlinsko_fallback_footer_nav() {
    echo '<ul class="footer-links">';
    echo '<li><a href="' . esc_url(home_url('/#novinky')) . '">Novinky</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#mladez')) . '">Mládež</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#klub')) . '">O klubu</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#partneri')) . '">Partneři</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#kontakt')) . '">Kontakty</a></li>';
    echo '</ul>';
}

function fczlinsko_fallback_footer_categories() {
    echo '<ul class="footer-links">';
    echo '<li><a href="#">Přípravky</a></li>';
    echo '<li><a href="#">Mladší žáci</a></li>';
    echo '<li><a href="#">Starší žáci</a></li>';
    echo '<li><a href="#">Dorost</a></li>';
    echo '</ul>';
}
