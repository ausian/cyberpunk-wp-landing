<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$modal_id = isset($args['id']) && is_string($args['id']) && $args['id'] !== '' ? $args['id'] : 'cp-modal';
$modal_title = isset($args['title']) && is_string($args['title']) && $args['title'] !== '' ? $args['title'] : 'Подробнее';
$modal_description = isset($args['description']) && is_string($args['description']) && $args['description'] !== ''
    ? $args['description']
    : 'Информация о проекте Cyberpunk 2077.';
$modal_cta_url = isset($args['cta_url']) && is_string($args['cta_url']) && $args['cta_url'] !== '' ? $args['cta_url'] : '#';
$modal_cta_label = isset($args['cta_label']) && is_string($args['cta_label']) && $args['cta_label'] !== '' ? $args['cta_label'] : 'Перейти';
$modal_title_id = $modal_id . '-title';
?>
<div id="<?php echo esc_attr($modal_id); ?>" class="c-modal" aria-hidden="true">
    <div class="c-modal__overlay" data-modal-close></div>
    <div class="c-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="<?php echo esc_attr($modal_title_id); ?>">
        <button class="c-modal__close" type="button" aria-label="Закрыть" data-modal-close>×</button>
        <h2 id="<?php echo esc_attr($modal_title_id); ?>" class="c-modal__title"><?php echo esc_html($modal_title); ?></h2>
        <p class="c-modal__text"><?php echo esc_html($modal_description); ?></p>
        <a class="c-button c-button--primary" href="<?php echo esc_url($modal_cta_url); ?>"><?php echo esc_html($modal_cta_label); ?></a>
    </div>
</div>
