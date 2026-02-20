<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
});

add_action('wp_enqueue_scripts', function (): void {
    $theme      = wp_get_theme();
    $theme_uri  = get_template_directory_uri();
    $theme_path = get_template_directory();

    $manifest_path = $theme_path . '/assets/dist/.vite/manifest.json';

    if (file_exists($manifest_path)) {
        $manifest = json_decode((string) file_get_contents($manifest_path), true, 512, JSON_THROW_ON_ERROR);

        if (!empty($manifest['assets/src/js/main.js']['file'])) {
            wp_enqueue_script(
                'cyberpunk-main',
                $theme_uri . '/assets/dist/' . $manifest['assets/src/js/main.js']['file'],
                [],
                $theme->get('Version'),
                true
            );
        }

        if (!empty($manifest['assets/src/js/main.js']['css'][0])) {
            wp_enqueue_style(
                'cyberpunk-style',
                $theme_uri . '/assets/dist/' . $manifest['assets/src/js/main.js']['css'][0],
                [],
                $theme->get('Version')
            );
            return;
        }
    }

    wp_enqueue_style(
        'cyberpunk-fallback-style',
        $theme_uri . '/style.css',
        [],
        $theme->get('Version')
    );
});
