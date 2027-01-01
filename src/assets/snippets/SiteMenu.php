<?php

$table = $modx->getFullTableName('site_content');
$query = $modx->db->select(
    'id,pagetitle',
    $table,
    '`published` = 1 AND `deleted` = 0 AND `parent` = 0',
    '`menuindex` ASC, `pagetitle` ASC'
);

$items = [];
while ($row = $modx->db->getRow($query)) {
    $items[] = sprintf(
        '<li><a href="%s">%s</a></li>',
        htmlspecialchars($modx->makeUrl((int)$row['id']), ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($row['pagetitle'], ENT_QUOTES, 'UTF-8')
    );
}

return $items ? '<nav aria-label="Основное меню"><ul class="site-menu">' . implode('', $items) . '</ul></nav>' : '';
