<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="cp-main">
    <section class="cp-hero">
        <p class="cp-kicker">WordPress Theme</p>
        <h1><?php bloginfo('name'); ?></h1>
        <p><?php bloginfo('description'); ?></p>
        <a href="<?php echo esc_url(admin_url()); ?>" class="cp-button">Открыть админку</a>
    </section>
</main>
<?php
get_footer();
