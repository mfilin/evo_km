<?php
return [
    'title' => 'CTA',
    'show_in_templates' => [2, 3, 4, 5],
    'order' => 110,
    'prepare' => 'PageBuilderLinksPrepare',
    'templates' => ['owner' => '@FILE pagebuilder/blocks/cta.tpl'],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'text' => ['caption' => 'Text', 'type' => 'richtext', 'theme' => 'mini', 'options' => ['height' => '120px']],
        'button_label' => ['caption' => 'Button label', 'type' => 'text'],
        'button_link_resource' => [
            'caption' => 'Button link resource', 'type' => 'dropdown',
            'elements' => '@SELECT pagetitle,id FROM [+PREFIX+]site_content WHERE published=1 ORDER BY pagetitle',
        ],
        'theme' => ['caption' => 'Theme', 'type' => 'dropdown', 'elements' => 'Default==default||Accent==accent', 'default' => 'default'],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
    ],
];
