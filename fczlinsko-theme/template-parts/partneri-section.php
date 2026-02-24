<?php
/**
 * Template Part: Partneři klubu
 */

$partneri_label    = 'Spolupráce';
$partneri_title    = 'PARTNEŘI KLUBU';
$partneri_subtitle = 'Děkujeme všem partnerům za podporu mládežnického fotbalu';

if (function_exists('get_field')) {
    $partneri_label    = get_field('partneri_label', 'option') ?: $partneri_label;
    $partneri_title    = get_field('partneri_title', 'option') ?: $partneri_title;
    $partneri_subtitle = get_field('partneri_subtitle', 'option') ?: $partneri_subtitle;
}

$partneri_args = array(
    'post_type'      => 'partner',
    'posts_per_page' => -1,
    'meta_key'       => 'partner_poradi',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
);
$partneri_query = new WP_Query($partneri_args);
?>

<section class="section section-gray" id="partneri">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php echo esc_html($partneri_label); ?></span>
            <h2><?php echo esc_html($partneri_title); ?></h2>
            <p><?php echo esc_html($partneri_subtitle); ?></p>
        </div>
        <?php if ($partneri_query->have_posts()) : ?>
            <?php $count = $partneri_query->post_count; ?>
            <div class="partners-grid" style="grid-template-columns: repeat(<?php echo min($count, 5); ?>, 1fr);">
                <?php while ($partneri_query->have_posts()) : $partneri_query->the_post(); ?>
                    <?php
                    $logo = null;
                    $url  = '#';
                    if (function_exists('get_field')) {
                        $logo = get_field('partner_logo');
                        $url  = get_field('partner_url') ?: '#';
                    }
                    if (!$logo && has_post_thumbnail()) {
                        $logo = array(
                            'url' => get_the_post_thumbnail_url(null, 'partner-logo'),
                            'alt' => get_the_title(),
                        );
                    }
                    ?>
                    <a href="<?php echo esc_url($url); ?>" class="partner-card" <?php echo $url !== '#' ? 'target="_blank" rel="noopener"' : ''; ?>>
                        <?php if ($logo) : ?>
                            <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?: get_the_title()); ?>" style="max-height: 90px; object-fit: contain;">
                        <?php else : ?>
                            <div class="partner-placeholder"><?php the_title(); ?></div>
                        <?php endif; ?>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p style="text-align: center; color: var(--gray-500);">Sekce partnerů bude brzy doplněna.</p>
        <?php endif; wp_reset_postdata(); ?>
    </div>
</section>
