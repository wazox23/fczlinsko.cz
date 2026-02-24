<?php
/**
 * The main template file (fallback)
 */
get_header(); ?>

<main>
    <?php if (have_posts()) : ?>
        <section class="section" style="background: var(--white);">
            <div class="container">
                <div class="section-header">
                    <span class="section-label">Blog</span>
                    <h2>PŘÍSPĚVKY</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                    <?php while (have_posts()) : the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="news-card" style="min-width: unset; max-width: unset;">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="news-card-image">
                                    <?php the_post_thumbnail('news-card'); ?>
                                </div>
                            <?php endif; ?>
                            <div class="news-card-body">
                                <div class="news-card-date"><?php echo get_the_date('j. F Y'); ?></div>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                <span class="read-more">Číst více</span>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
                <div style="text-align: center; margin-top: 32px;">
                    <?php the_posts_pagination(); ?>
                </div>
            </div>
        </section>
    <?php else : ?>
        <section class="section">
            <div class="container">
                <p>Žádné příspěvky k zobrazení.</p>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php get_footer();
