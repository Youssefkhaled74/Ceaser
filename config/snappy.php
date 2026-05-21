<?php

return [
    'pdf' => [
        'enabled' => true,
        'binary'  => '"C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe"', // Windows path
        // 'binary' => '/usr/local/bin/wkhtmltopdf', // Linux/Mac path
        'timeout' => false,
        'options' => [
            'encoding'      => 'UTF-8',
            'enable-local-file-access' => true,
        ],
        'env'     => [],
    ],
    'image' => [
        'enabled' => true,
        'binary'  => '"C:\Program Files\wkhtmltopdf\bin\wkhtmltoimage.exe"', // Windows path
        // 'binary' => '/usr/local/bin/wkhtmltoimage', // Linux/Mac path
        'timeout' => false,
        'options' => [
            'encoding'      => 'UTF-8',
        ],
        'env'     => [],
    ],
]; 