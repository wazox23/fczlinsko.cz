<?php
/**
 * Template Part: Novinky (3 nejnovější)
 */

$novinky_label    = 'Aktuálně';
$novinky_title    = 'NOVINKY Z KLUBU';
$novinky_subtitle = 'Nejnovější zprávy a události z FC Zlínsko';

if (function_exists('get_field')) {
    $novinky_label    = get_field('novinky_label', 'option') ?: $novinky_label;
    $novinky_title    = get_field('novinky_title', 'option') ?: $novinky_title;
    $novinky_subtitle = get_field('novinky_subtitle', 'option') ?: $novinky_subtitle;
}

$novinky_args = array(
    'post_type'      => 'novinka',
    'posts_per_page' => 3,
    'orderby'        => 'date',
    'order'          => 'DESC',
);
$novinky_query = new WP_Query($novinky_args);
?>

<section class="section" id="novinky" style="background: var(--white);">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label"><?php echo esc_html($novinky_label); ?></span>
            <h2><?php echo esc_html($novinky_title); ?></h2>
            <p><?php echo esc_html($novinky_subtitle); ?></p>
        </div>
        <?php if ($novinky_query->have_posts()) : ?>
            <div class="reveal" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                <?php while ($novinky_query->have_posts()) : $novinky_query->the_post(); ?>
                    <?php
                    $terms = get_the_terms(get_the_ID(), 'novinka_kategorie');
                    $tag = $terms ? $terms[0]->name : 'Novinka';
                    $datum = '';
                    if (function_exists('get_field')) {
                        $datum = get_field('novinka_datum');
                    }
                    if (!$datum) {
                        $datum = get_the_date('j. F Y');
                    }
                    $kratky_popis = '';
                    if (function_exists('get_field')) {
                        $kratky_popis = get_field('novinka_kratky_popis');
                    }
                    if (!$kratky_popis) {
                        $kratky_popis = wp_trim_words(get_the_excerpt(), 15);
                    }
                    ?>
                    <a href="<?php the_permalink(); ?>" class="news-card" style="min-width: unset; max-width: unset;">
                        <div class="news-card-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('news-card'); ?>
                            <?php endif; ?>
                            <span class="news-card-tag"><?php echo esc_html($tag); ?></span>
                        </div>
                        <div class="news-card-body">
                            <div class="news-card-date"><?php echo esc_html($datum); ?></div>
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo esc_html($kratky_popis); ?></p>
                            <span class="read-more">Číst více</span>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p style="text-align: center; color: var(--gray-500);">Zatím žádné novinky.</p>
        <?php endif; wp_reset_postdata(); ?>
    </div>
</section>
