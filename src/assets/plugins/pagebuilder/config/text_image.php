<?php
return [
    'title' => 'Text with image',
    'show_in_templates' => [2, 3, 4],
    'order' => 30,
    'prepare' => 'PageBuilderLinksPrepare',
    'templates' => ['owner' => '@FILE pagebuilder/blocks/text_image.tpl'],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'body' => ['caption' => 'Body', 'type' => 'richtext', 'theme' => 'mini', 'options' => ['height' => '220px']],
        'image' => ['caption' => 'Image', 'type' => 'image'],
        'alt' => ['caption' => 'Image alt', 'type' => 'text'],
        'image_position' => ['caption' => 'Image position', 'type' => 'dropdown', 'elements' => 'Right==right||Left==left', 'default' => 'right'],
        'link_resource' => [
            'caption' => 'Link resource', 'type' => 'dropdown',
            'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
        ],
        'link_label' => ['caption' => 'Link label', 'type' => 'text'],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
    ],
];
