<?php

return [
    'mode'                  => 'utf-8',
    'format'                => 'A4',
    'author'                => '',
    'subject'               => '',
    'keywords'              => '',
    'creator'               => 'Laravel Pdf',
    'display_mode'          => 'fullpage',
    'tempDir'               => base_path('../temp/'),
    'font_path'             => base_path('resources/fonts/'),
    'font_data' => [
        "hanuman" => [/* Khmer */
            'R' => "Hanuman.ttf",
            'useOTL' => 0xFF,
        ],
        // ...add as many as you want.
    ]

];
