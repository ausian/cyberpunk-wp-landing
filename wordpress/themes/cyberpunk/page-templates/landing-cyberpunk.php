<?php
/*
Template Name: Cyberpunk Landing
Template Post Type: page
*/

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main id="primary" class="cp-landing" role="main">
    <?php get_template_part('template-parts/sections/hero'); ?>
    <?php get_template_part('template-parts/sections/intro'); ?>
    <?php get_template_part('template-parts/sections/promo-form'); ?>
    <?php get_template_part('template-parts/sections/hp-promo'); ?>
    <?php get_template_part('template-parts/sections/buy-game'); ?>
    <?php get_template_part('template-parts/sections/site-footer'); ?>
</main>
<?php
get_footer();
