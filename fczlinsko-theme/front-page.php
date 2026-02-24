<?php
/**
 * Template: Front Page (Homepage)
 */
get_header();
?>

<main>
    <?php get_template_part('template-parts/hero-section'); ?>
    <?php get_template_part('template-parts/novinky-section'); ?>
    <?php get_template_part('template-parts/mladez-section'); ?>
    <?php get_template_part('template-parts/ubytovna-section'); ?>
    <?php get_template_part('template-parts/gallery-section'); ?>
    <?php get_template_part('template-parts/klub-section'); ?>
    <?php get_template_part('template-parts/partneri-section'); ?>
    <?php get_template_part('template-parts/kontakt-section'); ?>
</main>

<?php get_footer();
