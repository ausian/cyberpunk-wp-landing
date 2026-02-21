<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$intro_title = get_field('intro_title');
$intro_description = get_field('intro_description');
$intro_images = get_field('intro_images');

$title = is_string($intro_title) && $intro_title !== ''
    ? $intro_title
    : 'Найт-Сити изменит тебя навсегда!';

$description = is_string($intro_description) && $intro_description !== ''
    ? $intro_description
    : 'Cyberpunk 2077 — приключенческая ролевая игра, действие которой происходит в мегаполисе Найт-Сити.';

$build_intro_picture = static function (array $row, string $fallback_alt = ''): string {
    $adaptive = isset($row['adaptive_image']) && is_array($row['adaptive_image']) ? $row['adaptive_image'] : [];

    $mobile = $adaptive['mobile_image'] ?? ($row['adaptive_image_mobile_image'] ?? ($row['mobile_image'] ?? null));
    $tablet = $adaptive['tablet_image'] ?? ($row['adaptive_image_tablet_image'] ?? ($row['tablet_image'] ?? null));
    $desktop = $adaptive['desktop_image'] ?? ($row['adaptive_image_desktop_image'] ?? ($row['desktop_image'] ?? null));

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

    [$mobile_url, $mobile_alt, $mobile_width, $mobile_height] = $resolve_image($mobile);
    [$tablet_url, $tablet_alt, $tablet_width, $tablet_height] = $resolve_image($tablet);
    [$desktop_url, $desktop_alt, $desktop_width, $desktop_height] = $resolve_image($desktop);

    $img_url = $desktop_url !== '' ? $desktop_url : ($tablet_url !== '' ? $tablet_url : $mobile_url);

    if ($img_url === '') {
        return '';
    }

    $img_alt = $desktop_alt !== ''
        ? $desktop_alt
        : ($tablet_alt !== '' ? $tablet_alt : ($mobile_alt !== '' ? $mobile_alt : $fallback_alt));
    $img_width = $desktop_width > 0 ? $desktop_width : ($tablet_width > 0 ? $tablet_width : $mobile_width);
    $img_height = $desktop_height > 0 ? $desktop_height : ($tablet_height > 0 ? $tablet_height : $mobile_height);

    ob_start();
    ?>
    <picture class="s-intro__picture">
        <?php if ($mobile_url !== '') : ?>
            <source media="(max-width: 767px)" srcset="<?php echo esc_url($mobile_url); ?>">
        <?php endif; ?>

        <?php if ($tablet_url !== '') : ?>
            <source media="(max-width: 1279px)" srcset="<?php echo esc_url($tablet_url); ?>">
        <?php endif; ?>

        <img
            src="<?php echo esc_url($img_url); ?>"
            alt="<?php echo esc_attr($img_alt); ?>"
            loading="lazy"
            decoding="async"
            <?php if ($img_width > 0) : ?>width="<?php echo esc_attr((string) $img_width); ?>"<?php endif; ?>
            <?php if ($img_height > 0) : ?>height="<?php echo esc_attr((string) $img_height); ?>"<?php endif; ?>
        >
    </picture>
    <?php

    return (string) ob_get_clean();
};

$gallery_classes = [
    's-intro__gallery-item s-intro__gallery-item--small',
    's-intro__gallery-item s-intro__gallery-item--small',
    's-intro__gallery-item s-intro__gallery-item--wide',
];
?>
<section class="s-intro" aria-labelledby="intro-title">
    <div class="c-container s-intro__container">
        <h2 id="intro-title" class="c-heading c-heading--section"><?php echo esc_html($title); ?></h2>
        <div class="c-text c-text--body c-editor-content"><?php echo wp_kses_post($description); ?></div>

        <div class="s-intro__gallery" aria-label="Галерея скриншотов">
            <?php if (is_array($intro_images) && !empty($intro_images)) : ?>
                <?php foreach ($intro_images as $index => $image_row) : ?>
                    <?php
                    if (!is_array($image_row)) {
                        continue;
                    }

                    $item_class = $gallery_classes[$index] ?? 's-intro__gallery-item s-intro__gallery-item--small';
                    $picture = $build_intro_picture($image_row, 'Скриншот из Cyberpunk 2077');

                    if ($picture === '') {
                        continue;
                    }
                    ?>
                    <article class="<?php echo esc_attr($item_class); ?>">
                        <?php echo $picture; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </article>
                <?php endforeach; ?>
            <?php else : ?>
                <article class="s-intro__gallery-item s-intro__gallery-item--small"></article>
                <article class="s-intro__gallery-item s-intro__gallery-item--small"></article>
                <article class="s-intro__gallery-item s-intro__gallery-item--wide"></article>
            <?php endif; ?>
        </div>
    </div>
</section>
