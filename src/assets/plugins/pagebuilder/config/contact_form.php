<?php
return [
    'title' => 'Contact form',
    'show_in_templates' => [3, 5],
    'order' => 100,
    'templates' => ['owner' => '@FILE pagebuilder/blocks/contact_form.tpl'],
    'fields' => [
        'title' => ['caption' => 'Title', 'type' => 'text'],
        'form_id' => ['caption' => 'Form configuration key', 'type' => 'text'],
        'intro' => ['caption' => 'Intro', 'type' => 'richtext', 'theme' => 'mini', 'options' => ['height' => '120px']],
        'success_text' => ['caption' => 'Success text', 'type' => 'text'],
        'submit_label' => ['caption' => 'Submit label', 'type' => 'text', 'default' => 'Отправить'],
        'anchor' => ['caption' => 'Anchor', 'type' => 'text'],
    ],
];
