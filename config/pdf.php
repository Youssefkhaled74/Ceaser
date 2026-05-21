<?php

return [
    'mode'                  => 'utf-8',
    'format'               => 'A4',
    'default_font_size'    => '12',
    'default_font'         => 'cairo',
    'margin_left'          => 15,
    'margin_right'         => 15,
    'margin_top'           => 20,
    'margin_bottom'        => 20,
    'margin_header'        => 10,
    'margin_footer'        => 10,
    'orientation'          => 'P',
    'title'               => 'Vendor Report',
    'custom_font_dir'     => base_path('resources/fonts/'),
    'custom_font_data' 	=> [
        'cairo' => [
            'R'  => 'Cairo-Regular.ttf',
            'B'  => 'Cairo-Bold.ttf',
            'useOTL' => 0xFF,     // Required for Arabic
            'useKashida' => 75,   // Required for Arabic
        ]
    ],
    'auto_language_detection'  => true,
    'temp_dir'               => storage_path('app/pdf/'),
]; 