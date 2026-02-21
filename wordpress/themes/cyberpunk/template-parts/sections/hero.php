<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$hero_logo = get_field('hero_logo');
$hero_icons = get_field('hero_icons');
$hero_badge_title = get_field('hero_badge_title');
$hero_badge_button = get_field('hero_badge_button');
$hero_background = get_field('hero_background');

$hero_title = is_string($hero_badge_title) && $hero_badge_title !== '' ? $hero_badge_title : 'Доступно на всех платформах';

$hero_button_url = '#buy-game';
$hero_button_label = 'Узнать больше';
$hero_button_target = '_self';
$hero_modal_id = 'hero-modal';

if (is_array($hero_badge_button)) {
    if (!empty($hero_badge_button['url']) && is_string($hero_badge_button['url'])) {
        $hero_button_url = $hero_badge_button['url'];
    }

    if (!empty($hero_badge_button['title']) && is_string($hero_badge_button['title'])) {
        $hero_button_label = $hero_badge_button['title'];
    }

    if (!empty($hero_badge_button['target']) && is_string($hero_badge_button['target'])) {
        $hero_button_target = $hero_badge_button['target'];
    }
}

$bg_mobile = is_array($hero_background) && isset($hero_background['mobile_image']) && is_array($hero_background['mobile_image']) ? $hero_background['mobile_image'] : null;
$bg_tablet = is_array($hero_background) && isset($hero_background['tablet_image']) && is_array($hero_background['tablet_image']) ? $hero_background['tablet_image'] : null;
$bg_desktop = is_array($hero_background) && isset($hero_background['desktop_image']) && is_array($hero_background['desktop_image']) ? $hero_background['desktop_image'] : null;

$bg_desktop_url = is_array($bg_desktop) && !empty($bg_desktop['url']) ? (string) $bg_desktop['url'] : '';
$bg_tablet_url = is_array($bg_tablet) && !empty($bg_tablet['url']) ? (string) $bg_tablet['url'] : '';
$bg_mobile_url = is_array($bg_mobile) && !empty($bg_mobile['url']) ? (string) $bg_mobile['url'] : '';

$bg_img_url = $bg_desktop_url !== '' ? $bg_desktop_url : ($bg_tablet_url !== '' ? $bg_tablet_url : $bg_mobile_url);
$bg_alt = is_array($bg_desktop) && !empty($bg_desktop['alt']) ? (string) $bg_desktop['alt'] : $hero_title;
$bg_width = is_array($bg_desktop) && !empty($bg_desktop['width']) ? (int) $bg_desktop['width'] : 0;
$bg_height = is_array($bg_desktop) && !empty($bg_desktop['height']) ? (int) $bg_desktop['height'] : 0;

$logo_width = is_array($hero_logo) && !empty($hero_logo['width']) ? (int) $hero_logo['width'] : 0;
$logo_height = is_array($hero_logo) && !empty($hero_logo['height']) ? (int) $hero_logo['height'] : 0;
?>
<section class="s-hero" aria-labelledby="hero-title">
    <?php if ($bg_img_url !== '') : ?>
        <div class="s-hero__media" aria-hidden="true">
            <picture class="s-hero__picture">
                <?php if ($bg_mobile_url !== '') : ?>
                    <source media="(max-width: 425px)" srcset="<?php echo esc_url($bg_mobile_url); ?>">
                <?php endif; ?>

                <?php if ($bg_tablet_url !== '') : ?>
                    <source media="(max-width: 1279px)" srcset="<?php echo esc_url($bg_tablet_url); ?>">
                <?php endif; ?>

                <img
                    src="<?php echo esc_url($bg_img_url); ?>"
                    alt="<?php echo esc_attr($bg_alt); ?>"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                    <?php if ($bg_width > 0) : ?>width="<?php echo esc_attr((string) $bg_width); ?>"<?php endif; ?>
                    <?php if ($bg_height > 0) : ?>height="<?php echo esc_attr((string) $bg_height); ?>"<?php endif; ?>
                >
            </picture>
        </div>
    <?php endif; ?>

    <div class="c-container s-hero__container">
        <header class="s-hero__topbar">
            <a class="s-hero__brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="На главную">
                <?php if (is_array($hero_logo) && !empty($hero_logo['url'])) : ?>
                    <img
                        src="<?php echo esc_url((string) $hero_logo['url']); ?>"
                        alt="<?php echo esc_attr(!empty($hero_logo['alt']) ? (string) $hero_logo['alt'] : get_bloginfo('name')); ?>"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                        <?php if ($logo_width > 0) : ?>width="<?php echo esc_attr((string) $logo_width); ?>"<?php endif; ?>
                        <?php if ($logo_height > 0) : ?>height="<?php echo esc_attr((string) $logo_height); ?>"<?php endif; ?>
                    >
                <?php else : ?>
                    <?php bloginfo('name'); ?>
                <?php endif; ?>
            </a>
            <nav class="c-socials" aria-label="Социальные сети">
                <ul class="c-socials__list">
                    <?php if (is_array($hero_icons) && !empty($hero_icons)) : ?>
                        <?php foreach ($hero_icons as $index => $icon_row) : ?>
                            <?php
                            $icon_number = is_int($index) ? $index + 1 : 1;
                            $icon = isset($icon_row['icon']) && is_array($icon_row['icon']) ? $icon_row['icon'] : null;
                            $link = isset($icon_row['link']) && is_array($icon_row['link']) ? $icon_row['link'] : null;

                            $icon_url = is_array($icon) && !empty($icon['url']) ? (string) $icon['url'] : '';
                            $icon_alt = is_array($icon) && !empty($icon['alt']) ? (string) $icon['alt'] : 'Иконка ' . $icon_number;
                            $icon_width = is_array($icon) && !empty($icon['width']) ? (int) $icon['width'] : 0;
                            $icon_height = is_array($icon) && !empty($icon['height']) ? (int) $icon['height'] : 0;

                            $link_url = is_array($link) && !empty($link['url']) ? (string) $link['url'] : '#';
                            $link_title = is_array($link) && !empty($link['title']) ? (string) $link['title'] : $icon_alt;
                            $link_target = is_array($link) && !empty($link['target']) ? (string) $link['target'] : '_self';
                            $link_rel = $link_target === '_blank' ? 'noopener noreferrer' : '';
                            ?>
                            <li>
                                <a
                                    class="c-socials__link"
                                    href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>"
                                    <?php if ($link_rel !== '') : ?>rel="<?php echo esc_attr($link_rel); ?>"<?php endif; ?>
                                    aria-label="<?php echo esc_attr($link_title); ?>"
                                >
                                    <?php if ($icon_url !== '') : ?>
                                        <img
                                            src="<?php echo esc_url($icon_url); ?>"
                                            alt="<?php echo esc_attr($icon_alt); ?>"
                                            loading="lazy"
                                            decoding="async"
                                            <?php if ($icon_width > 0) : ?>width="<?php echo esc_attr((string) $icon_width); ?>"<?php endif; ?>
                                            <?php if ($icon_height > 0) : ?>height="<?php echo esc_attr((string) $icon_height); ?>"<?php endif; ?>
                                        >
                                    <?php else : ?>
                                        <?php echo esc_html($link_title); ?>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <li><a class="c-socials__link" href="#" aria-label="YouTube">YT</a></li>
                        <li><a class="c-socials__link" href="#" aria-label="VK">VK</a></li>
                        <li><a class="c-socials__link" href="#" aria-label="Facebook">FB</a></li>
                        <li><a class="c-socials__link" href="#" aria-label="X">X</a></li>
                        <li><a class="c-socials__link" href="#" aria-label="Twitch">TW</a></li>
                        <li><a class="c-socials__link" href="#" aria-label="Instagram">IG</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>

        <div class="s-hero__badge">
            <h1 id="hero-title" class="c-heading c-heading--display"><?php echo wp_kses($hero_title, ['br' => []]); ?></h1>
            <a
                class="c-button c-button--large"
                href="<?php echo esc_url($hero_button_url); ?>"
                target="<?php echo esc_attr($hero_button_target); ?>"
                data-modal-open="<?php echo esc_attr($hero_modal_id); ?>"
            ><?php echo esc_html($hero_button_label); ?></a>
        </div>
    </div>

    <?php
    get_template_part('template-parts/components/modal', null, [
        'id' => $hero_modal_id,
        'title' => 'Cyberpunk 2077',
        'description' => 'Погрузитесь в мир Найт-Сити: изучите платформы, акции и детали издания прямо на лендинге.',
        'cta_url' => '#buy-game',
        'cta_label' => 'Купить игру',
    ]);
    ?>
</section>
