<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$footer_logos = get_field('footer_logos');
$footer_links = get_field('footer_links');
$footer_copyright = get_field('footer_copyright');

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

$parsed_logos = [];
if (is_array($footer_logos)) {
    foreach ($footer_logos as $logo) {
        [$logo_url, $logo_alt] = $resolve_image($logo);
        if ($logo_url === '') {
            continue;
        }

        $parsed_logos[] = [
            'url' => $logo_url,
            'alt' => $logo_alt,
        ];
    }
}

$parsed_links = [];
if (is_array($footer_links)) {
    foreach ($footer_links as $link_row) {
        if (!is_array($link_row)) {
            continue;
        }

        $link = isset($link_row['link']) && is_array($link_row['link'])
            ? $link_row['link']
            : null;

        if (!$link && isset($link_row['footer_links_link']) && is_array($link_row['footer_links_link'])) {
            $link = $link_row['footer_links_link'];
        }

        if (!$link) {
            continue;
        }

        $url = isset($link['url']) && is_string($link['url']) ? $link['url'] : '';
        $title = isset($link['title']) && is_string($link['title']) ? $link['title'] : '';
        $target = isset($link['target']) && is_string($link['target']) && $link['target'] !== '' ? $link['target'] : '_self';

        if ($url === '' || $title === '') {
            continue;
        }

        $parsed_links[] = [
            'url' => $url,
            'title' => $title,
            'target' => $target,
        ];
    }
}

if (empty($parsed_links)) {
    $parsed_links = [
        ['url' => '#', 'title' => 'Лицензия', 'target' => '_self'],
        ['url' => '#', 'title' => 'Политика конфиденциальности', 'target' => '_self'],
    ];
}

$copyright = is_string($footer_copyright) && $footer_copyright !== ''
    ? $footer_copyright
    : 'CD PROJEKT®, Cyberpunk®, Cyberpunk 2077®';
?>
<footer class="s-site-footer" aria-label="Информация и ссылки">
    <?php if (!empty($parsed_logos)) : ?>
        <div class="s-site-footer__top">
            <div class="c-container s-site-footer__container">
                <div class="s-site-footer__logos">
                    <?php foreach ($parsed_logos as $logo) : ?>
                        <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" loading="lazy" decoding="async">
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="s-site-footer__middle">
        <div class="c-container s-site-footer__container">
            <nav class="s-site-footer__links" aria-label="Юридическая информация">
                <?php foreach ($parsed_links as $link) : ?>
                    <?php $link_rel = $link['target'] === '_blank' ? 'noopener noreferrer' : ''; ?>
                    <a
                        href="<?php echo esc_url($link['url']); ?>"
                        target="<?php echo esc_attr($link['target']); ?>"
                        <?php if ($link_rel !== '') : ?>rel="<?php echo esc_attr($link_rel); ?>"<?php endif; ?>
                    ><?php echo esc_html($link['title']); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>

    <div class="s-site-footer__bottom">
        <div class="c-container s-site-footer__container">
            <p class="s-site-footer__copyright"><?php echo esc_html($copyright); ?></p>
        </div>
    </div>
</footer>
