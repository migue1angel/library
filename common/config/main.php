<?php

return [
    // Aliases globales que cualquier aplicación (frontend/backend/console) puede usar.
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    // vendorPath compartido para que todas las apps carguen las mismas dependencias Composer.
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\caching\FileCache::class, // Cache básica descrita en "Caching Data".
        ],
        'authManager' => [
            'class' => \yii\rbac\DbManager::class,
        ],
    ],
];
