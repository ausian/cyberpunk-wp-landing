<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$buy_adaptive_image = get_field('buy_adaptive_image');
$buy_title = get_field('buy_title');
$buy_lists = get_field('buy_lists');
$buy_platform_title = get_field('buy_platform_title');
$buy_platform_image = get_field('buy_platform_image');

$title = is_string($buy_title) && $buy_title !== ''
    ? $buy_title
    : 'Купить игру Cyberpunk 2077';

$platform_title = is_string($buy_platform_title) && $buy_platform_title !== ''
    ? $buy_platform_title
    : 'Выберите платформу:';

$resolve_image = static function ($image): array {
    if (is_array($image)) {
        $url = isset($image['url']) && is_string($image['url']) ? $image['url'] : '';
        $alt = isset($image['alt']) && is_string($image['alt']) ? $image['alt'] : '';
        $width = isset($image['width']) ? (int) $image['width'] : 0;
        $height = isset($image['height']) ? (int) $image['height'] : 0;
        return [$url, $alt, $width, $height];
    }

    if (is_numeric($image) && (int) $image > 0) {
        $id = (int) $image;
        $url = (string) wp_get_attachment_image_url($id, 'full');
        $alt = (string) get_post_meta($id, '_wp_attachment_image_alt', true);
        $src = wp_get_attachment_image_src($id, 'full');
        $width = is_array($src) && isset($src[1]) ? (int) $src[1] : 0;
        $height = is_array($src) && isset($src[2]) ? (int) $src[2] : 0;
        return [$url, $alt, $width, $height];
    }

    return ['', '', 0, 0];
};

$resolve_adaptive_image = static function ($adaptive): array {
    if (!is_array($adaptive)) {
        $adaptive = [];
    }

    return [
        'mobile' => $adaptive['mobile_image'] ?? ($adaptive['buy_adaptive_image_mobile_image'] ?? get_field('buy_adaptive_image_mobile_image')),
        'tablet' => $adaptive['tablet_image'] ?? ($adaptive['buy_adaptive_image_tablet_image'] ?? get_field('buy_adaptive_image_tablet_image')),
        'desktop' => $adaptive['desktop_image'] ?? ($adaptive['buy_adaptive_image_desktop_image'] ?? get_field('buy_adaptive_image_desktop_image')),
    ];
};

$adaptive_sources = $resolve_adaptive_image($buy_adaptive_image);
[$mobile_url, $mobile_alt, $mobile_width, $mobile_height] = $resolve_image($adaptive_sources['mobile']);
[$tablet_url, $tablet_alt, $tablet_width, $tablet_height] = $resolve_image($adaptive_sources['tablet']);
[$desktop_url, $desktop_alt, $desktop_width, $desktop_height] = $resolve_image($adaptive_sources['desktop']);

$media_url = $desktop_url !== '' ? $desktop_url : ($tablet_url !== '' ? $tablet_url : $mobile_url);
$media_alt = $desktop_alt !== ''
    ? $desktop_alt
    : ($tablet_alt !== '' ? $tablet_alt : ($mobile_alt !== '' ? $mobile_alt : $title));
$media_width = $desktop_width > 0 ? $desktop_width : ($tablet_width > 0 ? $tablet_width : $mobile_width);
$media_height = $desktop_height > 0 ? $desktop_height : ($tablet_height > 0 ? $tablet_height : $mobile_height);

[$platform_image_url, $platform_image_alt, $platform_image_width, $platform_image_height] = $resolve_image($buy_platform_image);

$list_blocks = [];
if (is_array($buy_lists)) {
    foreach ($buy_lists as $list_row) {
        if (!is_array($list_row)) {
            continue;
        }

        $icon_list = isset($list_row['icon_list']) && is_array($list_row['icon_list']) ? $list_row['icon_list'] : [];

        $list_title = isset($icon_list['list_title']) && is_string($icon_list['list_title'])
            ? $icon_list['list_title']
            : (isset($list_row['icon_list_list_title']) && is_string($list_row['icon_list_list_title']) ? $list_row['icon_list_list_title'] : '');

        $items = isset($icon_list['items']) && is_array($icon_list['items'])
            ? $icon_list['items']
            : (isset($list_row['icon_list_items']) && is_array($list_row['icon_list_items']) ? $list_row['icon_list_items'] : []);

        $parsed_items = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $item_icon = $item['icon'] ?? ($item['icon_list_icon'] ?? null);
            $item_text = isset($item['text']) && is_string($item['text'])
                ? $item['text']
                : (isset($item['icon_list_text']) && is_string($item['icon_list_text']) ? $item['icon_list_text'] : '');

            if ($item_text === '') {
                continue;
            }

            [$item_icon_url, $item_icon_alt, $item_icon_width, $item_icon_height] = $resolve_image($item_icon);

            $parsed_items[] = [
                'icon_url' => $item_icon_url,
                'icon_alt' => $item_icon_alt,
                'icon_width' => $item_icon_width,
                'icon_height' => $item_icon_height,
                'text' => $item_text,
            ];
        }

        if ($list_title === '' && empty($parsed_items)) {
            continue;
        }

        $list_blocks[] = [
            'title' => $list_title,
            'items' => $parsed_items,
        ];
    }
}

if (empty($list_blocks)) {
    $list_blocks = [
        [
            'title' => 'В комплект входит:',
            'items' => [
                ['icon_url' => '', 'icon_alt' => '', 'text' => 'Футляр с игровыми дисками'],
                ['icon_url' => '', 'icon_alt' => '', 'text' => 'Футляр с кодом для загрузки игры и дисками (pc)'],
                ['icon_url' => '', 'icon_alt' => '', 'text' => 'Справочник с информацией об игровом мире'],
            ],
        ],
    ];
}
?>
<section id="buy-game" class="s-buy-game" aria-labelledby="buy-title">
    <div class="s-buy-game__media" aria-hidden="true">
        <?php if ($media_url !== '') : ?>
            <picture class="s-buy-game__picture">
                <?php if ($mobile_url !== '') : ?>
                    <source media="(max-width: 767px)" srcset="<?php echo esc_url($mobile_url); ?>">
                <?php endif; ?>

                <?php if ($tablet_url !== '') : ?>
                    <source media="(max-width: 1023px)" srcset="<?php echo esc_url($tablet_url); ?>">
                <?php endif; ?>

                <img
                    src="<?php echo esc_url($media_url); ?>"
                    alt="<?php echo esc_attr($media_alt); ?>"
                    loading="lazy"
                    decoding="async"
                    <?php if ($media_width > 0) : ?>width="<?php echo esc_attr((string) $media_width); ?>"<?php endif; ?>
                    <?php if ($media_height > 0) : ?>height="<?php echo esc_attr((string) $media_height); ?>"<?php endif; ?>
                >
            </picture>
        <?php endif; ?>
    </div>

    <div class="s-buy-game__content">
        <div class="s-buy-game__container">
            <h2 id="buy-title" class="c-heading c-heading--section"><?php echo esc_html($title); ?></h2>

            <?php foreach ($list_blocks as $block) : ?>
                <?php if ($block['title'] !== '' || !empty($block['items'])) : ?>
                    <div class="c-icon-list s-buy-game__icon-list">
                        <?php if ($block['title'] !== '') : ?>
                            <h3 class="c-icon-list__title"><?php echo esc_html($block['title']); ?></h3>
                        <?php endif; ?>

                        <?php if (!empty($block['items'])) : ?>
                            <ul class="c-icon-list__items">
                                <?php foreach ($block['items'] as $item) : ?>
                                    <li class="c-icon-list__item">
                                        <?php if ($item['icon_url'] !== '') : ?>
                                            <img
                                                class="c-icon-list__icon"
                                                src="<?php echo esc_url($item['icon_url']); ?>"
                                                alt="<?php echo esc_attr($item['icon_alt']); ?>"
                                                loading="lazy"
                                                decoding="async"
                                                <?php if (!empty($item['icon_width'])) : ?>width="<?php echo esc_attr((string) $item['icon_width']); ?>"<?php endif; ?>
                                                <?php if (!empty($item['icon_height'])) : ?>height="<?php echo esc_attr((string) $item['icon_height']); ?>"<?php endif; ?>
                                            >
                                        <?php endif; ?>
                                        <span><?php echo esc_html($item['text']); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="s-buy-game__platforms">
                <h3 class="s-buy-game__platforms-title"><?php echo esc_html($platform_title); ?></h3>
                <?php if ($platform_image_url !== '') : ?>
                    <div class="s-buy-game__platforms-image">
                        <img
                            src="<?php echo esc_url($platform_image_url); ?>"
                            alt="<?php echo esc_attr($platform_image_alt !== '' ? $platform_image_alt : $platform_title); ?>"
                            loading="lazy"
                            decoding="async"
                            <?php if ($platform_image_width > 0) : ?>width="<?php echo esc_attr((string) $platform_image_width); ?>"<?php endif; ?>
                            <?php if ($platform_image_height > 0) : ?>height="<?php echo esc_attr((string) $platform_image_height); ?>"<?php endif; ?>
                        >
                    </div>
                <?php else : ?>
                    <ul class="s-buy-game__platforms-fallback" aria-label="Платформы">
                        <li>PC</li>
                        <li>Xbox One</li>
                        <li>Stadia</li>
                        <li>PS4</li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
