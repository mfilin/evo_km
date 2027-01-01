<?php
return [
    'title' => 'Advantages',
    'show_in_templates' => [2, 3, 4],
    'order' => 50,
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/advantages.tpl',
        'items' => '@FILE pagebuilder/blocks/advantages_item.tpl',
    ],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
        'items' => [
            'caption' => 'Advantages', 'type' => 'group',
            'fields' => [
                'icon' => ['caption' => 'Icon text', 'type' => 'text'],
                'title' => ['caption' => 'Title', 'type' => 'text'],
                'text' => ['caption' => 'Text', 'type' => 'textarea', 'height' => '80px'],
            ],
        ],
    ],
];
