<?php

if (!isset($values) || !is_array($values)) {
    return;
}

$source = (int)($values['source_resource'] ?? 0);
$limit = max(1, min(20, (int)($values['limit'] ?? 3)));
$showDate = !empty($values['show_date']);

if ($source < 1) {
    $values['items'] = '';
    $values['empty_state'] = 'Новости появятся после добавления подтверждённых материалов.';
    return;
}

$table = $modx->getFullTableName('site_content');
$query = $modx->db->select(
    'id,pagetitle,alias,introtext,createdon',
    $table,
    "`parent` = {$source} AND `published` = 1 AND `deleted` = 0",
    '`publishedon` DESC, `createdon` DESC',
    $limit
);

$templatePath = MODX_BASE_PATH . 'assets/templates/pagebuilder/blocks/news_item.tpl';
$template = is_readable($templatePath) ? file_get_contents($templatePath) : '';
$items = '';

while ($row = $modx->db->getRow($query)) {
    $date = $row['createdon'] ? date('Y-m-d', (int)$row['createdon']) : '';
    $data = [
        'image' => '',
        'image_alt' => '',
        'date' => $showDate ? $date : '',
        'date_iso' => $date,
        'url' => $modx->makeUrl((int)$row['id']),
        'title' => htmlspecialchars($row['pagetitle'], ENT_QUOTES, 'UTF-8'),
        'summary' => htmlspecialchars(strip_tags($row['introtext']), ENT_QUOTES, 'UTF-8'),
    ];
    $items .= $modx->parseText($template, $data);
}

$values['items'] = $items;
$values['empty_state'] = $items === ''
    ? 'Раздел новостей будет опубликован после добавления подтверждённых материалов.'
    : '';
