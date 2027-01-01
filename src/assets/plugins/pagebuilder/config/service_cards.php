<?php
return [
    'title' => 'Service cards',
    'show_in_templates' => [2],
    'order' => 40,
    'prepare' => 'PageBuilderLinksPrepare',
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/service_cards.tpl',
        'items' => '@FILE pagebuilder/blocks/service_cards_item.tpl',
    ],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
        'items' => [
            'caption' => 'Services', 'type' => 'group',
            'fields' => [
                'resource' => [
                    'caption' => 'Service resource', 'type' => 'dropdown',
                    'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
                ],
                'image' => ['caption' => 'Image', 'type' => 'image'],
                'image_alt' => ['caption' => 'Image alt', 'type' => 'text'],
                'short' => ['caption' => 'Short text', 'type' => 'textarea', 'height' => '80px'],
                'link_label' => ['caption' => 'Link label', 'type' => 'text', 'default' => 'Подробнее'],
            ],
        ],
    ],
];
