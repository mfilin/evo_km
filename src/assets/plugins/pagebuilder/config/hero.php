<?php
return [
    'title' => 'Hero',
    'show_in_templates' => [2, 3, 4],
    'order' => 10,
    'prepare' => 'PageBuilderLinksPrepare',
    'image' => 'assets/plugins/pagebuilder/images/image-title.jpg',
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/hero.tpl',
    ],
    'fields' => [
        'eyebrow' => ['caption' => 'Eyebrow', 'type' => 'text'],
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'text' => ['caption' => 'Text', 'type' => 'richtext', 'theme' => 'mini', 'options' => ['height' => '120px']],
        'image' => ['caption' => 'Image', 'type' => 'image'],
        'image_alt' => ['caption' => 'Image alt', 'type' => 'text'],
        'primary_link_resource' => [
            'caption' => 'Primary link resource',
            'type' => 'dropdown',
            'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
        ],
        'primary_link_label' => ['caption' => 'Primary link label', 'type' => 'text'],
        'secondary_link_resource' => [
            'caption' => 'Secondary link resource',
            'type' => 'dropdown',
            'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
        ],
        'secondary_link_label' => ['caption' => 'Secondary link label', 'type' => 'text'],
        'theme' => [
            'caption' => 'Theme',
            'type' => 'dropdown',
            'elements' => 'Default==default||Light==light||Dark==dark',
            'default' => 'default',
        ],
    ],
];
