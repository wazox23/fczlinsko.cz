<?php
/**
 * Template: Single Novinka (article detail)
 */
get_header();
?>

<main>
    <!-- Article header bar -->
    <div class="article-detail-header">
        <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="article-back">&#8592; Zpět na hlavní stránku</a>
        </div>
    </div>

    <div class="article-body" style="transform: none; opacity: 1;">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $terms = get_the_terms(get_the_ID(), 'novinka_kategorie');
            $tag = $terms ? $terms[0]->name : '';
            $datum = '';
            if (function_exists('get_field')) {
                $datum = get_field('novinka_datum');
            }
            if (!$datum) {
                $datum = get_the_date('j. F Y');
            }
            ?>

            <?php if ($tag) : ?>
                <span class="article-tag"><?php echo esc_html($tag); ?></span>
            <?php endif; ?>

            <h1><?php the_title(); ?></h1>

            <div class="article-meta">
                <div class="article-date"><?php echo esc_html($datum); ?></div>
            </div>

            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', array('class' => 'article-hero-img')); ?>
            <?php endif; ?>

            <div class="article-text">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer();
