<?php
/**
 * Template Part: Galerie
 */

$galerie_label    = 'Fotogalerie';
$galerie_title    = 'MOMENTY ZE SEZÓNY';
$galerie_subtitle = 'Nejlepší okamžiky z tréninků, zápasů a klubových akcí';
$gallery          = array();

if (function_exists('get_field')) {
    $galerie_label    = get_field('galerie_label', 'option') ?: $galerie_label;
    $galerie_title    = get_field('galerie_title', 'option') ?: $galerie_title;
    $galerie_subtitle = get_field('galerie_subtitle', 'option') ?: $galerie_subtitle;
    $gallery          = get_field('galerie', 'option');
}
?>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php echo esc_html($galerie_label); ?></span>
            <h2><?php echo esc_html($galerie_title); ?></h2>
            <p><?php echo esc_html($galerie_subtitle); ?></p>
        </div>
        <?php if ($gallery && is_array($gallery)) : ?>
            <div class="gallery-grid reveal">
                <?php foreach ($gallery as $image) : ?>
                    <div class="gallery-item">
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?: $image['title']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p style="text-align: center; color: var(--gray-500);">Galerie bude brzy doplněna.</p>
        <?php endif; ?>
    </div>
</section>
