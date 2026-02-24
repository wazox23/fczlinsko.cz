<?php
/**
 * Template Part: Ubytovna
 */

$ubytovna_label    = 'Ubytování';
$ubytovna_title    = 'KLUBOVÁ UBYTOVNA';
$ubytovna_subtitle = 'Komfortní ubytování přímo u sportovního areálu';
$ubytovna_popis    = 'Nově zrekonstruovaná ubytovna přímo u sportovního areálu. Ideální pro sportovní týmy, soustředění i individuální hosty. Pouze 50 metrů od hřiště.';
$ubytovna_telefon  = '736 717 931';
$ubytovna_adresa   = 'Zlínská 240, Otrokovice';
$ubytovna_foto_1   = null;
$ubytovna_foto_2   = null;
$ubytovna_features = null;

if (function_exists('get_field')) {
    $ubytovna_label    = get_field('ubytovna_label', 'option') ?: $ubytovna_label;
    $ubytovna_title    = get_field('ubytovna_title', 'option') ?: $ubytovna_title;
    $ubytovna_subtitle = get_field('ubytovna_subtitle', 'option') ?: $ubytovna_subtitle;
    $ubytovna_popis    = get_field('ubytovna_popis', 'option') ?: $ubytovna_popis;
    $ubytovna_telefon  = get_field('ubytovna_telefon', 'option') ?: $ubytovna_telefon;
    $ubytovna_adresa   = get_field('ubytovna_adresa', 'option') ?: $ubytovna_adresa;
    $ubytovna_foto_1   = get_field('ubytovna_foto_1', 'option');
    $ubytovna_foto_2   = get_field('ubytovna_foto_2', 'option');
    $ubytovna_features = get_field('ubytovna_features', 'option');
}

$foto1_url = $ubytovna_foto_1 ? $ubytovna_foto_1['url'] : get_template_directory_uri() . '/images/ubytovna2.jpg';
$foto2_url = $ubytovna_foto_2 ? $ubytovna_foto_2['url'] : get_template_directory_uri() . '/images/ubytovna.jpg';
$bg_url    = $ubytovna_foto_2 ? $ubytovna_foto_2['url'] : get_template_directory_uri() . '/images/ubytovna.jpg';

// SVG icons for features
$feature_icons = array(
    'bed'     => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7v11a2 2 0 002 2h14a2 2 0 002-2V7"/><path d="M21 7H3l2-4h14l2 4z"/><path d="M7 11h4v4H7z"/></svg>',
    'parking' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 3v18"/></svg>',
    'wifi'    => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.55a11 11 0 0114.08 0"/><path d="M1.42 9a16 16 0 0121.16 0"/><path d="M8.53 16.11a6 6 0 016.95 0"/><circle cx="12" cy="20" r="1" fill="currentColor"/></svg>',
    'kitchen' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C6.48 2 2 6 2 10.5c0 3 2.5 5.5 5 7v4.5l3-2h2c5.52 0 10-4 10-8.5S17.52 2 12 2z"/><path d="M8 10h8"/><path d="M8 14h5"/></svg>',
    'shower'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v3m0 4v1"/><path d="M8 8c0-2.2 1.8-4 4-4s4 1.8 4 4"/><path d="M7 15l-2 6h14l-2-6"/><path d="M5 15h14"/></svg>',
    'laundry' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="2"/></svg>',
);

// Default features if ACF not filled
$default_features = array(
    array('icon' => 'bed',     'label' => 'Pokoje'),
    array('icon' => 'parking', 'label' => 'Parkování'),
    array('icon' => 'wifi',    'label' => 'WiFi'),
    array('icon' => 'kitchen', 'label' => 'Kuchyňka'),
    array('icon' => 'shower',  'label' => 'Sprchy'),
    array('icon' => 'laundry', 'label' => 'Prádelna'),
);

if (!$ubytovna_features || !is_array($ubytovna_features)) {
    $ubytovna_features = $default_features;
}
?>

<section class="section ubytovna section-dark" id="ubytovna">
    <div class="ubytovna-bg" style="background: url('<?php echo esc_url($bg_url); ?>') center 70%/cover no-repeat;"></div>
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php echo esc_html($ubytovna_label); ?></span>
            <h2><?php echo esc_html($ubytovna_title); ?></h2>
            <p style="color: rgba(255,255,255,0.65);"><?php echo esc_html($ubytovna_subtitle); ?></p>
        </div>
        <div class="ubytovna-grid reveal">
            <div class="ubytovna-content">
                <?php if ($ubytovna_popis) : ?>
                    <p><?php echo esc_html($ubytovna_popis); ?></p>
                <?php endif; ?>
                <div class="ubytovna-features">
                    <?php foreach ($ubytovna_features as $feature) : ?>
                        <span class="ubytovna-feature">
                            <?php
                            $icon_key = $feature['icon'] ?? '';
                            if (isset($feature_icons[$icon_key])) {
                                echo $feature_icons[$icon_key];
                            }
                            ?>
                            <?php echo esc_html($feature['label']); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                <div class="ubytovna-buttons">
                    <a href="tel:+420<?php echo esc_attr(str_replace(' ', '', $ubytovna_telefon)); ?>" class="btn-ubytovna-phone"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg> <?php echo esc_html($ubytovna_telefon); ?></a>
                    <a href="https://maps.google.com/?q=<?php echo esc_attr(urlencode($ubytovna_adresa)); ?>" target="_blank" class="btn-ubytovna-map"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg> <?php echo esc_html($ubytovna_adresa); ?></a>
                </div>
            </div>
            <div class="ubytovna-photos">
                <div class="ubytovna-photo">
                    <img src="<?php echo esc_url($foto1_url); ?>" alt="Pokoj ubytovny">
                </div>
                <div class="ubytovna-photo">
                    <img src="<?php echo esc_url($foto2_url); ?>" alt="Budova ubytovny">
                </div>
            </div>
        </div>
    </div>
</section>
