<?php

return [
    'id' => 'app-tests',
    'basePath' => dirname(__DIR__),
    'components' => [
       'db' => require __DIR__ . '/db.php',

        // Disable sessions completely for tests
        'session' => [
    'class' => 'yii\web\Session',
    'useCookies' => false,
    'isSession' => false,
],

        // Fix cookieValidationKey error
        'request' => [
            'cookieValidationKey' => 'test-key-123',
            'enableCsrfValidation' => false,
        ],

        // Fix login tests
        'user' => [
            'identityClass' => 'app\models\User',
            'enableSession' => false,
        ],

        // Mailer for ContactForm tests
        'mailer' => [
            'useFileTransport' => true,
        ],
    ],
];
