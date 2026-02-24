<?php
/**
 * Template Part: Hero Section with Carousel
 */

$hero_args = array(
    'post_type'      => 'novinka',
    'posts_per_page' => 5,
    'meta_key'       => 'novinka_hero',
    'meta_value'     => '1',
    'orderby'        => 'date',
    'order'          => 'DESC',
);
$hero_query = new WP_Query($hero_args);

$hero_title    = 'FC ZLÍNSKO';
$hero_subtitle = 'Oficiální stránky fotbalového klubu. Rozvíjíme mládežnický fotbal a budujeme komunitu ve Zlínském kraji.';
$btn1_text     = 'Mládežnické týmy';
$btn1_link     = '#mladez';
$btn2_text     = 'Kontakt';
$btn2_link     = '#kontakt';

if (function_exists('get_field')) {
    $hero_title    = get_field('hero_title', 'option') ?: $hero_title;
    $hero_subtitle = get_field('hero_subtitle', 'option') ?: $hero_subtitle;
    $btn1_text     = get_field('hero_btn1_text', 'option') ?: $btn1_text;
    $btn1_link     = get_field('hero_btn1_link', 'option') ?: $btn1_link;
    $btn2_text     = get_field('hero_btn2_text', 'option') ?: $btn2_text;
    $btn2_link     = get_field('hero_btn2_link', 'option') ?: $btn2_link;
}

// Resolve anchor links to full URLs
$btn1_url = (strpos($btn1_link, '#') === 0) ? home_url('/' . $btn1_link) : $btn1_link;
$btn2_url = (strpos($btn2_link, '#') === 0) ? home_url('/' . $btn2_link) : $btn2_link;
?>

<section class="hero" id="hero">
    <div class="hero-bg-layer hero-bg-1 active"></div>
    <div class="container hero-split">
        <div class="hero-content">
            <div class="hero-title-row">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.png'); ?>" alt="FC Zlínsko" class="hero-title-logo">
                <h1 class="hero-title-text"><?php echo esc_html($hero_title); ?></h1>
            </div>
            <p class="hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>
            <div class="hero-buttons">
                <?php if ($btn1_text) : ?>
                    <a href="<?php echo esc_url($btn1_url); ?>" class="btn btn-outline"><?php echo esc_html($btn1_text); ?></a>
                <?php endif; ?>
                <?php if ($btn2_text) : ?>
                    <a href="<?php echo esc_url($btn2_url); ?>" class="btn btn-outline"><?php echo esc_html($btn2_text); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-news">
            <div class="news-wrapper">
                <div class="news-grid" id="newsGrid1">
                    <?php if ($hero_query->have_posts()) : $i = 0; ?>
                        <?php while ($hero_query->have_posts()) : $hero_query->the_post(); ?>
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
                            <a href="<?php the_permalink(); ?>" class="news-card<?php echo $i === 0 ? ' carousel-active' : ''; ?>">
                                <div class="news-card-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('hero-carousel'); ?>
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
                        <?php $i++; endwhile; ?>
                    <?php else : ?>
                        <div class="news-card carousel-active" style="display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.05);">
                            <div class="news-card-body" style="text-align: center;">
                                <h3>Vítejte na stránkách FC Zlínsko</h3>
                                <p>Přidejte novinky s příznakem "hero" pro zobrazení v carousel.</p>
                            </div>
                        </div>
                    <?php endif; wp_reset_postdata(); ?>
                </div>
            </div>
            <div class="carousel-controls" data-grid="newsGrid1">
                <button class="carousel-btn" onclick="changeSlideFor('newsGrid1', -1)">&#8249;</button>
                <div class="carousel-dots" id="dots1"></div>
                <button class="carousel-btn" onclick="changeSlideFor('newsGrid1', 1)">&#8250;</button>
            </div>
        </div>
    </div>
</section>
