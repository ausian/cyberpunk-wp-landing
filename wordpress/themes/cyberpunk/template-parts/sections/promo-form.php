<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$promo_badge_image = get_field('promo_badge_image');
$promo_title = get_field('promo_title');
$promo_description = get_field('promo_description');
$promo_adaptive_image = get_field('promo_adaptive_image');

$title = is_string($promo_title) && $promo_title !== ''
    ? $promo_title
    : 'Играй и выигрывай!';

$description = is_string($promo_description) && $promo_description !== ''
    ? $promo_description
    : 'Заполни форму, чтобы принять участие в розыгрыше призов.';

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
        'mobile' => $adaptive['mobile_image'] ?? ($adaptive['promo_adaptive_image_mobile_image'] ?? get_field('promo_adaptive_image_mobile_image')),
        'tablet' => $adaptive['tablet_image'] ?? ($adaptive['promo_adaptive_image_tablet_image'] ?? get_field('promo_adaptive_image_tablet_image')),
        'desktop' => $adaptive['desktop_image'] ?? ($adaptive['promo_adaptive_image_desktop_image'] ?? get_field('promo_adaptive_image_desktop_image')),
    ];
};

$badge_image = $promo_badge_image;
[$badge_url, $badge_alt, $badge_width, $badge_height] = $resolve_image($badge_image);

$adaptive_sources = $resolve_adaptive_image($promo_adaptive_image);
$mobile = $adaptive_sources['mobile'];
$tablet = $adaptive_sources['tablet'];
$desktop = $adaptive_sources['desktop'];

[$mobile_url, $mobile_alt, $mobile_width, $mobile_height] = $resolve_image($mobile);
[$tablet_url, $tablet_alt, $tablet_width, $tablet_height] = $resolve_image($tablet);
[$desktop_url, $desktop_alt, $desktop_width, $desktop_height] = $resolve_image($desktop);

$img_url = $desktop_url !== '' ? $desktop_url : ($tablet_url !== '' ? $tablet_url : $mobile_url);
$img_alt = $desktop_alt !== ''
    ? $desktop_alt
    : ($tablet_alt !== '' ? $tablet_alt : ($mobile_alt !== '' ? $mobile_alt : $title));
$img_width = $desktop_width > 0 ? $desktop_width : ($tablet_width > 0 ? $tablet_width : $mobile_width);
$img_height = $desktop_height > 0 ? $desktop_height : ($tablet_height > 0 ? $tablet_height : $mobile_height);

$top_shadow_mobile_url = get_theme_file_uri('/assets/images/section-shadows/top-shadow-mobile.webp');
$top_shadow_tablet_url = get_theme_file_uri('/assets/images/section-shadows/top-shadow-tablet.webp');
$top_shadow_desktop_url = get_theme_file_uri('/assets/images/section-shadows/top-shadow-desktop.webp');

$status_raw = isset($_GET['promo_form_status']) ? wp_unslash($_GET['promo_form_status']) : '';
$status = is_string($status_raw) ? sanitize_key($status_raw) : '';
$status_messages = [
    'success' => 'Форма успешно отправлена.',
    'invalid_nonce' => 'Ошибка безопасности. Обновите страницу и попробуйте снова.',
    'invalid_form' => 'Проверьте заполнение формы и попробуйте снова.',
    'invalid_file' => 'Поддерживаются только файлы .png, .jpg, .jpeg, .pdf (до 10 МБ).',
    'upload_error' => 'Не удалось загрузить файл. Попробуйте другой файл.',
    'mail_error' => 'Не удалось отправить письмо. Попробуйте позже.',
];
$status_message = isset($status_messages[$status]) ? $status_messages[$status] : '';
$status_type = $status === 'success' ? 'success' : 'error';
?>
<section class="s-promo-form" aria-labelledby="promo-title">
    <picture class="s-promo-form__top-shadow" aria-hidden="true">
        <source media="(min-width: 1024px)" srcset="<?php echo esc_url($top_shadow_desktop_url); ?>">
        <source media="(min-width: 768px)" srcset="<?php echo esc_url($top_shadow_tablet_url); ?>">
        <img
            src="<?php echo esc_url($top_shadow_mobile_url); ?>"
            alt=""
            role="presentation"
            loading="lazy"
            decoding="async"
            width="412"
            height="90"
        >
    </picture>

    <div class="c-container s-promo-form__container">
        <aside class="s-promo-form__visual" aria-hidden="true">
            <?php if ($img_url !== '') : ?>
                <picture class="s-promo-form__picture">
                    <?php if ($mobile_url !== '') : ?>
                        <source media="(max-width: 767px)" srcset="<?php echo esc_url($mobile_url); ?>">
                    <?php endif; ?>

                    <?php if ($tablet_url !== '') : ?>
                        <source media="(max-width: 1023px)" srcset="<?php echo esc_url($tablet_url); ?>">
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
            <?php endif; ?>
        </aside>

        <div class="s-promo-form__content">
            <div class="s-promo-form__intro">
                <div class="s-promo-form__headline">
                    <?php if ($badge_url !== '') : ?>
                        <div class="s-promo-form__badge">
                            <img
                                src="<?php echo esc_url($badge_url); ?>"
                                alt="<?php echo esc_attr($badge_alt !== '' ? $badge_alt : 'Акция'); ?>"
                                loading="lazy"
                                decoding="async"
                                <?php if ($badge_width > 0) : ?>width="<?php echo esc_attr((string) $badge_width); ?>"<?php endif; ?>
                                <?php if ($badge_height > 0) : ?>height="<?php echo esc_attr((string) $badge_height); ?>"<?php endif; ?>
                            >
                        </div>
                    <?php else : ?>
                        <p class="s-promo-form__badge">Акция</p>
                    <?php endif; ?>

                    <h2 id="promo-title" class="c-heading c-heading--section"><?php echo esc_html($title); ?></h2>
                </div>
                <div class="c-text c-text--body c-editor-content"><?php echo wp_kses_post($description); ?></div>
            </div>

            <?php if ($status_message !== '') : ?>
                <p class="s-promo-form__status s-promo-form__status--<?php echo esc_attr($status_type); ?>" role="status">
                    <?php echo esc_html($status_message); ?>
                </p>
            <?php endif; ?>

            <form class="s-promo-form__form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="cp_submit_promo_form">
                <?php wp_nonce_field('cp_submit_promo_form', 'cp_promo_nonce'); ?>

                <label class="s-promo-form__sr-only" for="promo-name">Как тебя зовут?</label>
                <input
                    class="s-promo-form__input"
                    id="promo-name"
                    name="promo_name"
                    type="text"
                    placeholder="Как тебя зовут?"
                    required
                >

                <label class="s-promo-form__sr-only" for="promo-email">Твой e-mail</label>
                <input
                    class="s-promo-form__input"
                    id="promo-email"
                    name="promo_email"
                    type="email"
                    placeholder="Твой e-mail"
                    required
                >

                <label class="s-promo-form__file">
                    <input class="s-promo-form__file-input" type="file" name="promo_screenshot" accept=".png,.jpg,.jpeg,.pdf" required>
                    <span class="s-promo-form__file-label">Прикрепить скриншот</span>
                    <span class="s-promo-form__file-name" data-file-name>Файл не выбран</span>
                    <span class="s-promo-form__file-types">.png / .jpg / .pdf</span>
                </label>

                <button class="c-button c-button--primary" type="submit">Отправить</button>

                <label class="s-promo-form__consent">
                    <input type="checkbox" name="promo_consent" required>
                    <span>Согласен(а) на обработку персональных данных</span>
                </label>
            </form>
        </div>
    </div>
</section>
