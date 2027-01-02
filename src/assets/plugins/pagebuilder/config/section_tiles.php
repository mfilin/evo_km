<?php

return [
    'title' => 'Section tiles',
    'show_in_templates' => [2],
    'order' => 15,
    'prepare' => 'PageBuilderLinksPrepare',
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/section_tiles.tpl',
        'items' => '@FILE pagebuilder/blocks/section_tiles_item.tpl',
    ],
    'fields' => [
        'items' => [
            'caption' => 'Tiles',
            'type' => 'group',
            'fields' => [
                'image' => ['caption' => 'Image', 'type' => 'image'],
                'image_alt' => ['caption' => 'Image alt', 'type' => 'text'],
                'label' => ['caption' => 'Label', 'type' => 'text'],
                'link' => ['caption' => 'Link', 'type' => 'text'],
            ],
        ],
    ],
];
