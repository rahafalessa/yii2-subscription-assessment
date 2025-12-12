<?php

return yii\helpers\ArrayHelper::merge(
    require __DIR__ . '/../../config/web.php',
    [
        'id' => 'app-tests',

        'components' => [

            'session' => [
                'class' => 'yii\web\Session',
                'useCookies' => false,
                'timeout' => 1,
            ],

            'request' => [
                'enableCsrfValidation' => false,
                'cookieValidationKey' => 'test-key',
            ],

            'mailer' => [
                'useFileTransport' => true,
            ],

            'user' => [
                'identityClass' => 'app\models\User',
                'enableSession' => false,
            ],

            'db' => [
                'class' => 'yii\db\Connection',
                'dsn' => 'mysql:host=localhost;dbname=subscription_db',
                'username' => 'root',
                'password' => '',
                'charset' => 'utf8',
            ],
        ],
    ]
);
