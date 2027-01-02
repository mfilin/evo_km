<?php
// Импорт content.json в Evolution CMS CE 3.1.x.
// php import.php /путь/к/корню_сайта content.json [--write]
if (PHP_SAPI !== 'cli' || $argc < 3) exit("php import.php WEBROOT content.json [--write]\n");
$jsonFile = realpath($argv[2]);
if (!$jsonFile) exit("Не найден content.json\n");
$write = in_array('--write', $argv);
define('MODX_API_MODE', true);
define('MODX_CLI', true);
require rtrim($argv[1], '/') . '/index.php';

use EvolutionCMS\Models\SiteContent;

// читаем после загрузки CMS: её index.php затирает одноимённые переменные
$rows = json_decode(file_get_contents($jsonFile), true);
if (!is_array($rows)) exit("Не читается content.json\n");

function ensure(array $data, bool $write): int
{
    $found = SiteContent::withTrashed()->where('parent', $data['parent'])->where('alias', $data['alias'])->first();
    if ($found) { echo "есть      {$data['alias']}\n"; return $found->id; }
    echo ($write ? "создаю    " : "создал бы ") . $data['alias'] . "\n";
    if (!$write) return -1;
    return SiteContent::create($data + [
        'type' => 'document', 'contentType' => 'text/html', 'published' => 0,
        'richtext' => 1, 'template' => 0, 'searchable' => 1, 'cacheable' => 1,
    ])->id;
}

$folders = [];
foreach (['news' => 'Новости компании', 'post' => 'Статьи'] as $alias => $title) {
    $folders[$alias] = ensure(['parent' => 0, 'alias' => $alias, 'pagetitle' => $title, 'isfolder' => 1], $write);
}
foreach ($rows as $i) {
    if (!empty($i['warn_modx_tags'])) { echo "ПРОПУСК (теги MODX) {$i['path']}\n"; continue; }
    $folder = $i['kind'] === 'page' ? null : $i['kind'];
    $data = [
        'parent' => $folder ? $folders[$folder] : 0,
        'alias' => $folder ? substr($i['path'], strlen($folder) + 1) : $i['path'],
        'pagetitle' => $i['title'], 'longtitle' => $i['longtitle'],
        'description' => $i['description'], 'content' => $i['content'],
        'hidemenu' => 1,
    ];
    if ($i['date']) $data['publishedon'] = strtotime($i['date']);
    ensure($data, $write);
}
echo $write ? "Готово. Обновите кэш в админке.\n" : "Пробный запуск, БД не менялась. Для записи: --write\n";
