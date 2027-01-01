<?php
return [
    'title' => 'Gallery',
    'show_in_templates' => [2, 3, 4, 5],
    'order' => 60,
    'prepare' => 'PageBuilderLinksPrepare',
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/gallery.tpl',
        'items' => '@FILE pagebuilder/blocks/gallery_item.tpl',
    ],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'source_resource' => [
            'caption' => 'Gallery resource', 'type' => 'dropdown',
            'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
        ],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
        'items' => [
            'caption' => 'Images', 'type' => 'group',
            'fields' => [
                'image' => ['caption' => 'Image', 'type' => 'image'],
                'alt' => ['caption' => 'Image alt', 'type' => 'text'],
                'caption' => ['caption' => 'Caption', 'type' => 'text'],
                'link_resource' => [
                    'caption' => 'Link resource', 'type' => 'dropdown',
                    'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
                ],
            ],
        ],
    ],
];
