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
        }

        $is_landing_template = false;
        $queried_id = get_queried_object_id();

        if (is_int($queried_id) && $queried_id > 0) {
            $template_slug = get_page_template_slug($queried_id);
            $is_landing_template = $template_slug === 'page-templates/landing-cyberpunk.php';
        }

        if (!$is_landing_template && is_front_page()) {
            $front_page_id = (int) get_option('page_on_front');
            if ($front_page_id > 0) {
                $is_landing_template = get_page_template_slug($front_page_id) === 'page-templates/landing-cyberpunk.php';
            }
        }

        if ($is_landing_template && !empty($manifest['assets/src/js/modal.js']['file'])) {
            wp_enqueue_script(
                'cyberpunk-modal',
                $theme_uri . '/assets/dist/' . $manifest['assets/src/js/modal.js']['file'],
                [],
                $theme->get('Version'),
                true
            );

            if (!empty($manifest['assets/src/js/modal.js']['css'][0])) {
                wp_enqueue_style(
                    'cyberpunk-modal-style',
                    $theme_uri . '/assets/dist/' . $manifest['assets/src/js/modal.js']['css'][0],
                    [],
                    $theme->get('Version')
                );
            }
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
