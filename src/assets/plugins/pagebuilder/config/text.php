<?php
return [
    'title' => 'Text',
    'show_in_templates' => [3, 4, 5],
    'order' => 20,
    'templates' => ['owner' => '@FILE pagebuilder/blocks/text.tpl'],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'body' => ['caption' => 'Body', 'type' => 'richtext', 'theme' => 'mini', 'options' => ['height' => '260px']],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
        'width' => ['caption' => 'Width', 'type' => 'dropdown', 'elements' => 'Standard==standard||Narrow==narrow||Wide==wide', 'default' => 'standard'],
    ],
];
