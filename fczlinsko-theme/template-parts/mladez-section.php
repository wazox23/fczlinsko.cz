<?php
/**
 * Template Part: Mládežnické týmy
 */

$mladez_label    = 'Mládežnická akademie';
$mladez_title    = 'NAŠE TÝMY';
$mladez_subtitle = 'Věnujeme se rozvoji mladých fotbalistů ve všech věkových kategoriích';

if (function_exists('get_field')) {
    $mladez_label    = get_field('mladez_label', 'option') ?: $mladez_label;
    $mladez_title    = get_field('mladez_title', 'option') ?: $mladez_title;
    $mladez_subtitle = get_field('mladez_subtitle', 'option') ?: $mladez_subtitle;
}

$tymy_args = array(
    'post_type'      => 'tym',
    'posts_per_page' => -1,
    'meta_key'       => 'tym_poradi',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
);
$tymy_query = new WP_Query($tymy_args);
?>

<section class="section section-gray" id="mladez">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php echo esc_html($mladez_label); ?></span>
            <h2><?php echo esc_html($mladez_title); ?></h2>
            <p><?php echo esc_html($mladez_subtitle); ?></p>
        </div>
        <?php if ($tymy_query->have_posts()) : ?>
            <div class="categories-grid reveal">
                <?php while ($tymy_query->have_posts()) : $tymy_query->the_post(); ?>
                    <?php
                    $kategorie = '';
                    $kratky_popis = '';
                    if (function_exists('get_field')) {
                        $kategorie = get_field('tym_vekova_kategorie');
                        $kratky_popis = get_field('tym_kratky_popis');
                    }
                    ?>
                    <div class="category-card">
                        <div class="category-card-image">
                            <?php if ($kategorie) : ?>
                                <span class="category-card-badge"><?php echo esc_html($kategorie); ?></span>
                            <?php endif; ?>
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('category-card'); ?>
                            <?php endif; ?>
                        </div>
                        <div class="category-card-body">
                            <h3><?php the_title(); ?></h3>
                            <?php if ($kratky_popis) : ?>
                                <p><?php echo esc_html($kratky_popis); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url(home_url('/#kontakt')); ?>" class="category-link">Kontakt na trenéra &#8594;</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; wp_reset_postdata(); ?>
    </div>
</section>
