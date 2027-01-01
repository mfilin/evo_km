<?php
return [
    'title' => 'FAQ',
    'show_in_templates' => [3],
    'order' => 90,
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/faq.tpl',
        'items' => '@FILE pagebuilder/blocks/faq_item.tpl',
    ],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
        'items' => [
            'caption' => 'Questions', 'type' => 'group',
            'fields' => [
                'question' => ['caption' => 'Question', 'type' => 'text'],
                'answer' => ['caption' => 'Answer', 'type' => 'richtext', 'theme' => 'mini', 'options' => ['height' => '160px']],
                'open' => ['caption' => 'Open initially', 'type' => 'checkbox', 'elements' => [1 => 'Open']],
            ],
        ],
    ],
];
