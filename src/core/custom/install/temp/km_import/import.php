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
use Illuminate\Support\Facades\DB;

// читаем после загрузки CMS: её index.php затирает одноимённые переменные
$rows = json_decode(file_get_contents($jsonFile), true);
if (!is_array($rows)) exit("Не читается content.json\n");

function templateId(string $alias): int
{
    static $ids = [];
    if (!isset($ids[$alias])) {
        $id = DB::table('site_templates')->where('templatealias', $alias)->value('id');
        if (!$id) exit("Не найден шаблон {$alias}\n");
        $ids[$alias] = (int) $id;
    }
    return $ids[$alias];
}

function ensure(array $data, bool $write): int
{
    $found = SiteContent::withTrashed()->where('parent', $data['parent'])->where('alias', $data['alias'])->first();
    if ($found) {
        $newContent = trim((string)($data['content'] ?? ''));
        if ($write && $newContent !== '' && trim((string)$found->content) === '') {
            $found->content = $data['content'];
            $found->save();
            echo "заполнено {$data['alias']}\n";
        } else {
            echo "есть      {$data['alias']}\n";
        }
        return $found->id;
    }
    echo ($write ? "создаю    " : "создал бы ") . $data['alias'] . "\n";
    if (!$write) return -1;
    return SiteContent::create($data + [
        'type' => 'document', 'contentType' => 'text/html', 'published' => 1,
        'richtext' => 1, 'template' => templateId('page'), 'searchable' => 1, 'cacheable' => 1,
    ])->id;
}

$folders = [];
foreach (['news' => ['Новости компании', 'news-list'], 'post' => ['Статьи', 'article-list']] as $alias => [$title, $template]) {
    $folders[$alias] = ensure([
        'parent' => 0, 'alias' => $alias, 'pagetitle' => $title, 'isfolder' => 1,
        'published' => 1, 'template' => templateId($template), 'hidemenu' => 1,
    ], $write);
}
$templates = [
    'page' => templateId('page'),
    'news' => templateId('news-item'),
    'post' => templateId('article-item'),
];
foreach ($rows as $i) {
    if (!empty($i['warn_modx_tags'])) { echo "ПРОПУСК (теги MODX) {$i['path']}\n"; continue; }
    $folder = $i['kind'] === 'page' ? null : $i['kind'];
    $data = [
        'parent' => $folder ? $folders[$folder] : 0,
        'alias' => $folder ? substr($i['path'], strlen($folder) + 1) : $i['path'],
        'pagetitle' => html_entity_decode((string) $i['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'longtitle' => html_entity_decode((string) $i['longtitle'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'description' => $i['description'], 'content' => $i['content'],
        'published' => 1, 'template' => $templates[$i['kind']], 'hidemenu' => 1,
    ];
    if ($i['date']) $data['publishedon'] = strtotime($i['date']);
    ensure($data, $write);
}
echo $write ? "Готово. Обновите кэш в админке.\n" : "Пробный запуск, БД не менялась. Для записи: --write\n";
