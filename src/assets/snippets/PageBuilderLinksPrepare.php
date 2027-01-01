<?php

if (!isset($values) || !is_array($values)) {
    return;
}

$url = static function ($id) use ($modx) {
    $id = (int)$id;
    return $id > 0 ? htmlspecialchars($modx->makeUrl($id), ENT_QUOTES, 'UTF-8') : '';
};

$link = static function ($id, $label) use ($url) {
    $href = $url($id);
    if ($href === '') {
        return '';
    }
    return '<a class="pb-link" href="' . $href . '">' .
        htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8') . '</a>';
};

if (array_key_exists('primary_link_resource', $values)) {
    $values['primary_link_html'] = $link($values['primary_link_resource'], $values['primary_link_label'] ?? '');
}
if (array_key_exists('secondary_link_resource', $values)) {
    $values['secondary_link_html'] = $link($values['secondary_link_resource'], $values['secondary_link_label'] ?? '');
}
if (array_key_exists('link_resource', $values)) {
    $values['link_html'] = $link($values['link_resource'], $values['link_label'] ?? '');
}
if (array_key_exists('button_link_resource', $values)) {
    $values['button_html'] = '';
    $href = $url($values['button_link_resource']);
    if ($href !== '') {
        $values['button_html'] = '<a class="pb-button pb-button--primary" href="' . $href . '">' .
            htmlspecialchars((string)($values['button_label'] ?? ''), ENT_QUOTES, 'UTF-8') . '</a>';
    }
}
if (array_key_exists('source_resource', $values)) {
    $sourceUrl = $url($values['source_resource']);
    $values['source_html'] = $sourceUrl === ''
        ? ''
        : '<a class="pb-link" href="' . $sourceUrl . '">Открыть раздел</a>';
}
if (array_key_exists('image', $values)) {
    $image = trim((string)$values['image']);
    $values['image_html'] = $image === ''
        ? ''
        : '<img src="' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '" alt="' .
          htmlspecialchars((string)($values['image_alt'] ?? $values['alt'] ?? ''), ENT_QUOTES, 'UTF-8') .
          '" loading="lazy">';
}

if (isset($values['items']) && is_array($values['items'])) {
    $hasItems = false;
    foreach ($values['items'] as &$item) {
        if (isset($item['resource'])) {
            $id = (int)$item['resource'];
            $item['resource_url'] = $url($id);
            $item['resource_title'] = $id > 0
                ? htmlspecialchars((string)$modx->getField('pagetitle', $id), ENT_QUOTES, 'UTF-8')
                : '';
            $item['card_link_html'] = $link($id, $item['link_label'] ?? '');
        }
        if (isset($item['link_resource'])) {
            $item['link_url'] = $url($item['link_resource']);
        }
        if (array_key_exists('image', $item)) {
            $image = trim((string)$item['image']);
            $item['image_html'] = $image === ''
                ? ''
                : '<img src="' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '" alt="' .
                  htmlspecialchars((string)($item['image_alt'] ?? $item['alt'] ?? ''), ENT_QUOTES, 'UTF-8') .
                  '" loading="lazy">';
            $hasItems = $hasItems || $image !== '';
        }
        $hasItems = $hasItems || !empty($item['resource']);
    }
    unset($item);
    if (!$hasItems && isset($values['source_resource'])) {
        $values['empty_state'] = 'Галерея будет опубликована после добавления подтверждённых материалов.';
    } elseif (!$hasItems && isset($values['title']) && isset($values['items'])) {
        $values['empty_state'] = 'Карточки услуг появятся после создания и проверки ресурсов услуг.';
    } else {
        $values['empty_state'] = '';
    }
}
