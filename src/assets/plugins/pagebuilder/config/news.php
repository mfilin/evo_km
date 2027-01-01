<?php
return [
    'title' => 'News',
    'show_in_templates' => [2],
    'order' => 80,
    'prepare' => 'PageBuilderNewsPrepare',
    'templates' => ['owner' => '@FILE pagebuilder/blocks/news.tpl'],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'source_resource' => [
            'caption' => 'News resource', 'type' => 'dropdown',
            'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
        ],
        'limit' => ['caption' => 'Limit', 'type' => 'text', 'default' => '3'],
        'show_date' => ['caption' => 'Show date', 'type' => 'checkbox', 'elements' => [1 => 'Yes'], 'default' => [1]],
        'show_image' => ['caption' => 'Show image', 'type' => 'checkbox', 'elements' => [1 => 'Yes'], 'default' => [1]],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
    ],
];
