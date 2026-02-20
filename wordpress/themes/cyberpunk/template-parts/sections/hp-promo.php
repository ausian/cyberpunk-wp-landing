<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$hp_adaptive_image = get_field('hp_adaptive_image');
$hp_title = get_field('hp_title');
$hp_description = get_field('hp_description');
$hp_icon_list = get_field('hp_icon_list');
$hp_button_link = get_field('hp_button_link');

$title = is_string($hp_title) && $hp_title !== ''
    ? $hp_title
    : 'Полное погружение вместе с HP';

$description = is_string($hp_description) && $hp_description !== ''
    ? $hp_description
    : 'Современные технологии изображения и высокая частота обновления.';

$resolve_image = static function ($image): array {
    if (is_array($image)) {
        $url = isset($image['url']) && is_string($image['url']) ? $image['url'] : '';
        $alt = isset($image['alt']) && is_string($image['alt']) ? $image['alt'] : '';
        return [$url, $alt];
    }

    if (is_numeric($image) && (int) $image > 0) {
        $id = (int) $image;
        $url = (string) wp_get_attachment_image_url($id, 'full');
        $alt = (string) get_post_meta($id, '_wp_attachment_image_alt', true);
        return [$url, $alt];
    }

    return ['', ''];
};

$resolve_adaptive_image = static function ($adaptive): array {
    if (!is_array($adaptive)) {
        $adaptive = [];
    }

    return [
        'mobile' => $adaptive['mobile_image'] ?? ($adaptive['hp_adaptive_image_mobile_image'] ?? get_field('hp_adaptive_image_mobile_image')),
        'tablet' => $adaptive['tablet_image'] ?? ($adaptive['hp_adaptive_image_tablet_image'] ?? get_field('hp_adaptive_image_tablet_image')),
        'desktop' => $adaptive['desktop_image'] ?? ($adaptive['hp_adaptive_image_desktop_image'] ?? get_field('hp_adaptive_image_desktop_image')),
    ];
};

$adaptive_sources = $resolve_adaptive_image($hp_adaptive_image);
[$mobile_url, $mobile_alt] = $resolve_image($adaptive_sources['mobile']);
[$tablet_url, $tablet_alt] = $resolve_image($adaptive_sources['tablet']);
[$desktop_url, $desktop_alt] = $resolve_image($adaptive_sources['desktop']);

$image_url = $desktop_url !== '' ? $desktop_url : ($tablet_url !== '' ? $tablet_url : $mobile_url);
$image_alt = $desktop_alt !== ''
    ? $desktop_alt
    : ($tablet_alt !== '' ? $tablet_alt : ($mobile_alt !== '' ? $mobile_alt : $title));

$list_title = '';
$list_items = [];

if (is_array($hp_icon_list)) {
    $list_title = isset($hp_icon_list['list_title']) && is_string($hp_icon_list['list_title'])
        ? $hp_icon_list['list_title']
        : (isset($hp_icon_list['hp_icon_list_list_title']) && is_string($hp_icon_list['hp_icon_list_list_title']) ? $hp_icon_list['hp_icon_list_list_title'] : '');

    $list_items = isset($hp_icon_list['items']) && is_array($hp_icon_list['items'])
        ? $hp_icon_list['items']
        : (isset($hp_icon_list['hp_icon_list_items']) && is_array($hp_icon_list['hp_icon_list_items']) ? $hp_icon_list['hp_icon_list_items'] : []);
}

if (empty($list_items)) {
    $list_items = get_field('hp_icon_list_items');
    if (!is_array($list_items)) {
        $list_items = [];
    }
}

if ($list_title === '') {
    $raw_list_title = get_field('hp_icon_list_list_title');
    $list_title = is_string($raw_list_title) ? $raw_list_title : '';
}

$button_url = '#';
$button_label = 'Подробнее';
$button_target = '_self';

if (is_array($hp_button_link)) {
    $button_url = isset($hp_button_link['url']) && is_string($hp_button_link['url']) && $hp_button_link['url'] !== ''
        ? $hp_button_link['url']
        : $button_url;
    $button_label = isset($hp_button_link['title']) && is_string($hp_button_link['title']) && $hp_button_link['title'] !== ''
        ? $hp_button_link['title']
        : $button_label;
    $button_target = isset($hp_button_link['target']) && is_string($hp_button_link['target']) && $hp_button_link['target'] !== ''
        ? $hp_button_link['target']
        : $button_target;
}

$top_shadow_mobile_url = get_theme_file_uri('/assets/images/section-shadows/top-shadow-y-mobile.webp');
$top_shadow_tablet_url = get_theme_file_uri('/assets/images/section-shadows/top-shadow-y-tablet.webp');
$top_shadow_desktop_url = get_theme_file_uri('/assets/images/section-shadows/top-shadow-y-desktop.webp');
?>
<section class="s-hp-promo" aria-labelledby="hp-title">
    <picture class="s-hp-promo__top-shadow" aria-hidden="true">
        <source media="(min-width: 1024px)" srcset="<?php echo esc_url($top_shadow_desktop_url); ?>">
        <source media="(min-width: 768px)" srcset="<?php echo esc_url($top_shadow_tablet_url); ?>">
        <img
            src="<?php echo esc_url($top_shadow_mobile_url); ?>"
            alt=""
            role="presentation"
            loading="lazy"
            decoding="async"
        >
    </picture>

    <div class="c-container s-hp-promo__container">
        <div class="s-hp-promo__media" aria-hidden="true">
            <?php if ($image_url !== '') : ?>
                <picture class="s-hp-promo__picture">
                    <?php if ($mobile_url !== '') : ?>
                        <source media="(max-width: 767px)" srcset="<?php echo esc_url($mobile_url); ?>">
                    <?php endif; ?>

                    <?php if ($tablet_url !== '') : ?>
                        <source media="(max-width: 1023px)" srcset="<?php echo esc_url($tablet_url); ?>">
                    <?php endif; ?>

                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy" decoding="async">
                </picture>
            <?php endif; ?>
        </div>

        <div class="s-hp-promo__content">
            <h2 id="hp-title" class="c-heading c-heading--section"><?php echo esc_html($title); ?></h2>
            <div class="c-text c-text--body c-editor-content"><?php echo wp_kses_post($description); ?></div>

            <?php if ($list_title !== '' || !empty($list_items)) : ?>
                <div class="c-icon-list s-hp-promo__icon-list">
                    <?php if ($list_title !== '') : ?>
                        <h3 class="c-icon-list__title"><?php echo esc_html($list_title); ?></h3>
                    <?php endif; ?>

                    <?php if (!empty($list_items)) : ?>
                        <ul class="c-icon-list__items">
                            <?php foreach ($list_items as $item) : ?>
                                <?php
                                if (!is_array($item)) {
                                    continue;
                                }

                                $item_icon = $item['icon'] ?? ($item['hp_icon_list_icon'] ?? null);
                                $item_text = isset($item['text']) && is_string($item['text'])
                                    ? $item['text']
                                    : (isset($item['hp_icon_list_text']) && is_string($item['hp_icon_list_text']) ? $item['hp_icon_list_text'] : '');

                                [$item_icon_url, $item_icon_alt] = $resolve_image($item_icon);
                                if ($item_text === '') {
                                    continue;
                                }
                                ?>
                                <li class="c-icon-list__item">
                                    <?php if ($item_icon_url !== '') : ?>
                                        <img
                                            class="c-icon-list__icon"
                                            src="<?php echo esc_url($item_icon_url); ?>"
                                            alt="<?php echo esc_attr($item_icon_alt !== '' ? $item_icon_alt : ''); ?>"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    <?php endif; ?>
                                    <span><?php echo esc_html($item_text); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <a class="c-button c-button--dark" href="<?php echo esc_url($button_url); ?>" target="<?php echo esc_attr($button_target); ?>"><?php echo esc_html($button_label); ?></a>
        </div>
    </div>
</section>
