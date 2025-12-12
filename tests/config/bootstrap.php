<?php

// Load Composer autoload
require_once __DIR__ . '/../../vendor/autoload.php';

// Load Yii
require_once __DIR__ . '/../../vendor/yiisoft/yii2/Yii.php';

// Set aliases required for tests
Yii::setAlias('@tests', dirname(__DIR__));
Yii::setAlias('@app', dirname(__DIR__) . '/../');
