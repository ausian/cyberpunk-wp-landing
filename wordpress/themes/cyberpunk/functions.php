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

function cp_is_landing_template_context(): bool
{
    $queried_id = get_queried_object_id();

    if (is_int($queried_id) && $queried_id > 0) {
        $template_slug = get_page_template_slug($queried_id);
        if ($template_slug === 'page-templates/landing-cyberpunk.php') {
            return true;
        }
    }

    if (is_front_page()) {
        $front_page_id = (int) get_option('page_on_front');
        if ($front_page_id > 0) {
            return get_page_template_slug($front_page_id) === 'page-templates/landing-cyberpunk.php';
        }
    }

    return false;
}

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
        }

        $is_landing_template = cp_is_landing_template_context();

        if ($is_landing_template && !empty($manifest['assets/src/js/modal.js']['file'])) {
            wp_enqueue_script(
                'cyberpunk-modal',
                $theme_uri . '/assets/dist/' . $manifest['assets/src/js/modal.js']['file'],
                [],
                $theme->get('Version'),
                true
            );
        }

        return;
    }

    wp_enqueue_style(
        'cyberpunk-fallback-style',
        $theme_uri . '/style.css',
        [],
        $theme->get('Version')
    );
});

add_action('wp_enqueue_scripts', function (): void {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
}, 100);

add_filter('script_loader_tag', function (string $tag, string $handle, string $src): string {
    $deferred_handles = ['cyberpunk-main', 'cyberpunk-modal'];

    if (!in_array($handle, $deferred_handles, true)) {
        return $tag;
    }

    return sprintf(
        '<script src="%s" id="%s-js" defer></script>' . "\n",
        esc_url($src),
        esc_attr($handle)
    );
}, 10, 3);

add_filter('style_loader_tag', function (string $html, string $handle, string $href, string $media): string {
    if ($handle !== 'cyberpunk-style') {
        return $html;
    }

    $media_attr = $media !== '' && $media !== 'all' ? ' media="' . esc_attr($media) . '"' : '';
    $safe_href = esc_url($href);

    return '<link rel="preload" href="' . $safe_href . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'"' . $media_attr . '>' . "\n"
        . '<noscript><link rel="stylesheet" href="' . $safe_href . '"' . $media_attr . '></noscript>' . "\n";
}, 10, 4);

add_action('wp_head', function (): void {
    if (!cp_is_landing_template_context()) {
        return;
    }

    $critical_css = <<<'CSS'
*{box-sizing:border-box}html,body{margin:0;padding:0}body{font-family:"Roboto",sans-serif;background:#fff;color:#111}
.cp-landing{display:block}
.s-hero{position:relative;min-height:100vh;color:#fff;overflow:hidden}
.s-hero__media{position:absolute;inset:0;z-index:0}
.s-hero__media img{width:100%;height:100%;object-fit:cover}
.c-container{width:min(100%,1280px);margin-inline:auto;padding-inline:10px}
.s-hero__container{position:relative;z-index:2;display:flex;flex-direction:column;justify-content:space-between;gap:2rem;min-height:100vh;padding-top:1rem;padding-inline:0}
.s-hero__topbar{display:flex;align-items:center;justify-content:space-around;flex-wrap:wrap;gap:1rem}
.s-hero__brand img{display:block;height:50px;width:auto}
.c-socials__list{list-style:none;margin:0;padding:0;display:flex;gap:1rem}
.c-socials__link{display:inline-flex;align-items:center;justify-content:center}
.s-hero__badge{position:relative;align-self:stretch;max-width:none;color:#000;padding:1.5rem .75rem}
.s-hero__badge::before{content:"";position:absolute;inset:0;z-index:0;background:#f8f200;clip-path:polygon(0 16%,10% 0,100% 0,100% calc(100% - 1.875rem),calc(100% - 1.875rem) 100%,0 100%)}
.s-hero__badge::after{content:"";position:absolute;inset:0;z-index:0;background:#fff;clip-path:polygon(100% calc(100% - 1.875rem),100% 100%,calc(100% - 1.875rem) 100%)}
.s-hero__badge>*{position:relative;z-index:1}
.c-heading{margin:0;font-family:"Archangelsk",sans-serif;font-weight:400;line-height:1}
.c-heading--display{font-size:2rem;margin-bottom:1rem;text-align:center}
.c-button{display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border:0;cursor:pointer}
.c-button--large{background:#000;color:#f8f200;padding:1rem 3rem;font-size:1.125rem;font-family:"Roboto",sans-serif}
.s-hero__badge .c-button{display:flex;width:fit-content;max-width:fit-content;margin-inline:auto;text-align:center}
@media (min-width:768px){.c-container{padding-inline:25px}.s-hero__topbar{justify-content:space-between;flex-wrap:nowrap}.s-hero__badge{align-self:flex-end;max-width:42rem;background:#f8f200;clip-path:polygon(0 12%,6% 0,100% 0,100% calc(100% - 4.375rem),calc(100% - 4.375rem) 100%,0 100%);padding:3.5rem}.s-hero__badge::before,.s-hero__badge::after{content:none}.c-heading--display{font-size:3.875rem;line-height:.83;text-align:left}.s-hero__badge .c-button{display:inline-flex;width:auto;margin-inline:0}.s-hero__brand img{height:70px}}
@media (min-width:1024px){.c-container{padding-inline:30px}.s-hero__badge{clip-path:polygon(0 12%,6% 0,100% 0,100% calc(100% - 4.375rem),calc(100% - 4.375rem) 100%,0 100%)}}
CSS;

    echo '<style id="cp-critical-css">' . $critical_css . '</style>' . "\n";
}, 2);

function cp_normalize_meta_text(string $text): string
{
    $normalized = wp_strip_all_tags($text, true);
    $normalized = preg_replace('/\s+/u', ' ', $normalized);
    $normalized = is_string($normalized) ? trim($normalized) : '';

    return $normalized;
}

function cp_limit_meta_description(string $text, int $max_length = 160): string
{
    if ($text === '') {
        return '';
    }

    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($text) <= $max_length) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $max_length - 1)) . '…';
    }

    if (strlen($text) <= $max_length) {
        return $text;
    }

    return rtrim(substr($text, 0, $max_length - 1)) . '…';
}

function cp_resolve_meta_description(): string
{
    $post_id = get_queried_object_id();
    $candidates = [];

    if (is_singular() && is_int($post_id) && $post_id > 0) {
        $template_slug = get_page_template_slug($post_id);

        if ($template_slug === 'page-templates/landing-cyberpunk.php' && function_exists('get_field')) {
            $intro_description = get_field('intro_description', $post_id);
            $hero_title = get_field('hero_badge_title', $post_id);

            if (is_string($intro_description) && $intro_description !== '') {
                $candidates[] = $intro_description;
            }

            if (is_string($hero_title) && $hero_title !== '') {
                $candidates[] = $hero_title;
            }
        }

        $excerpt = get_the_excerpt($post_id);
        if (is_string($excerpt) && $excerpt !== '') {
            $candidates[] = $excerpt;
        }

        $post = get_post($post_id);
        if ($post instanceof WP_Post && is_string($post->post_content) && $post->post_content !== '') {
            $candidates[] = $post->post_content;
        }
    }

    $site_description = get_bloginfo('description');
    if (is_string($site_description) && $site_description !== '') {
        $candidates[] = $site_description;
    }

    foreach ($candidates as $candidate) {
        $normalized = cp_normalize_meta_text((string) $candidate);
        if ($normalized !== '') {
            return cp_limit_meta_description($normalized);
        }
    }

    return '';
}

add_action('wp_head', function (): void {
    if (is_admin() || is_feed()) {
        return;
    }

    $description = cp_resolve_meta_description();
    if ($description === '') {
        return;
    }

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
}, 1);

function cp_promo_form_redirect_url(string $status): string
{
    $referer = wp_get_referer();
    $base_url = is_string($referer) && $referer !== '' ? $referer : home_url('/');
    $url = remove_query_arg('promo_form_status', $base_url);

    return add_query_arg('promo_form_status', $status, $url);
}

function cp_handle_promo_form_submit(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        wp_safe_redirect(cp_promo_form_redirect_url('invalid_form'));
        exit;
    }

    $nonce = isset($_POST['cp_promo_nonce']) ? sanitize_text_field(wp_unslash($_POST['cp_promo_nonce'])) : '';
    if ($nonce === '' || !wp_verify_nonce($nonce, 'cp_submit_promo_form')) {
        wp_safe_redirect(cp_promo_form_redirect_url('invalid_nonce'));
        exit;
    }

    $name = isset($_POST['promo_name']) ? sanitize_text_field(wp_unslash($_POST['promo_name'])) : '';
    $email = isset($_POST['promo_email']) ? sanitize_email(wp_unslash($_POST['promo_email'])) : '';
    $consent = isset($_POST['promo_consent']) ? (string) wp_unslash($_POST['promo_consent']) : '';

    if ($name === '' || $email === '' || !is_email($email) || $consent === '') {
        wp_safe_redirect(cp_promo_form_redirect_url('invalid_form'));
        exit;
    }

    if (!isset($_FILES['promo_screenshot']) || !is_array($_FILES['promo_screenshot'])) {
        wp_safe_redirect(cp_promo_form_redirect_url('invalid_file'));
        exit;
    }

    $file = $_FILES['promo_screenshot'];
    $file_name = isset($file['name']) && is_string($file['name']) ? $file['name'] : '';
    $file_size = isset($file['size']) ? (int) $file['size'] : 0;
    $file_error = isset($file['error']) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;

    if ($file_name === '' || $file_error !== UPLOAD_ERR_OK || $file_size <= 0 || $file_size > 10 * 1024 * 1024) {
        wp_safe_redirect(cp_promo_form_redirect_url('invalid_file'));
        exit;
    }

    $ext = strtolower((string) pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array($ext, $allowed_exts, true)) {
        wp_safe_redirect(cp_promo_form_redirect_url('invalid_file'));
        exit;
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';

    $upload = wp_handle_upload(
        $file,
        [
            'test_form' => false,
            'mimes' => [
                'jpg|jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'pdf' => 'application/pdf',
            ],
        ]
    );

    if (!is_array($upload) || isset($upload['error']) || empty($upload['file'])) {
        error_log('Promo form upload error: ' . (is_array($upload) && isset($upload['error']) ? $upload['error'] : 'unknown'));
        wp_safe_redirect(cp_promo_form_redirect_url('upload_error'));
        exit;
    }

    $attachment_path = (string) $upload['file'];
    $to = (string) get_option('admin_email');
    $subject = 'Новая заявка с формы Cyberpunk';
    $message_lines = [
        'Имя: ' . $name,
        'Email: ' . $email,
        'Дата: ' . wp_date('Y-m-d H:i:s'),
        'Сайт: ' . home_url('/'),
    ];
    $message = implode("\n", $message_lines);
    $headers = ['Reply-To: ' . $name . ' <' . $email . '>'];

    $sent = wp_mail($to, $subject, $message, $headers, [$attachment_path]);

    if (file_exists($attachment_path)) {
        unlink($attachment_path);
    }

    if (!$sent) {
        error_log('Promo form mail send failed for email: ' . $email);
        wp_safe_redirect(cp_promo_form_redirect_url('mail_error'));
        exit;
    }

    wp_safe_redirect(cp_promo_form_redirect_url('success'));
    exit;
}

add_action('admin_post_nopriv_cp_submit_promo_form', 'cp_handle_promo_form_submit');
add_action('admin_post_cp_submit_promo_form', 'cp_handle_promo_form_submit');

add_action('wp_mail_failed', function (WP_Error $error): void {
    error_log('wp_mail_failed: ' . $error->get_error_message());
});

add_filter('wp_mail_from', function (string $from): string {
    if (defined('CP_SMTP_FROM') && CP_SMTP_FROM !== '') {
        return (string) CP_SMTP_FROM;
    }

    return 'no-reply@example.com';
});

add_filter('wp_mail_from_name', function (string $from_name): string {
    if (defined('CP_SMTP_FROM_NAME') && CP_SMTP_FROM_NAME !== '') {
        return (string) CP_SMTP_FROM_NAME;
    }

    return 'Cyberpunk Landing';
});

add_action('phpmailer_init', function (PHPMailer\PHPMailer\PHPMailer $phpmailer): void {
    $smtp_host = defined('CP_SMTP_HOST') ? (string) CP_SMTP_HOST : '';
    $smtp_port = defined('CP_SMTP_PORT') ? (int) CP_SMTP_PORT : 0;

    if ($smtp_host === '' || $smtp_port <= 0) {
        return;
    }

    $phpmailer->isSMTP();
    $phpmailer->Host = $smtp_host;
    $phpmailer->Port = $smtp_port;
    $phpmailer->SMTPAuth = false;
    $phpmailer->SMTPSecure = false;
});
