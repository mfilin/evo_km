<?php
return [
    'title' => 'Price table',
    'show_in_templates' => [6],
    'order' => 70,
    'templates' => [
        'owner' => '@FILE pagebuilder/blocks/price_table.tpl',
        'columns' => '@FILE pagebuilder/blocks/price_table_column.tpl',
        'rows' => '@FILE pagebuilder/blocks/price_table_row.tpl',
    ],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'note' => ['caption' => 'Note', 'type' => 'textarea', 'height' => '80px'],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
        'columns' => [
            'caption' => 'Columns', 'type' => 'group',
            'fields' => ['label' => ['caption' => 'Column label', 'type' => 'text']],
        ],
        'rows' => [
            'caption' => 'Rows', 'type' => 'group',
            'fields' => [
                'name' => ['caption' => 'Name', 'type' => 'text'],
                'description' => ['caption' => 'Description', 'type' => 'text'],
                'unit' => ['caption' => 'Unit', 'type' => 'text'],
                'price' => ['caption' => 'Price', 'type' => 'text'],
            ],
        ],
    ],
];
