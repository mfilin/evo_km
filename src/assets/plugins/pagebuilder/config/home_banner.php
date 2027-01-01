<?php

return [
    'title' => 'Home banner',
    'show_in_templates' => [2],
    'order' => 5,
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/home_banner.tpl',
    ],
    'fields' => [
        'image' => ['caption' => 'Image', 'type' => 'image'],
        'image_alt' => ['caption' => 'Image alt', 'type' => 'text'],
    ],
];
