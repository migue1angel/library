<?php

$params = array_merge(
    // Parámetros compartidos -> common/config (capítulo "Configuring Yii Applications").
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    // Parámetros exclusivos del frontend.
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend', // Identificador de la app (útil para logs / múltiples apps).
    'basePath' => dirname(__DIR__), // Ruta base; define dónde buscar controllers, views, etc.
    'bootstrap' => ['log'], // Componentes iniciales que deben levantarse en cada request.
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend', // Protege formularios, separado del backend para evitar conflictos.
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true], // Cookie distinta por app.
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend', // Evita compartir sesión con backend (del manual advanced template).
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error', // Centraliza manejo de errores.
        ],
        /*
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [ // Define reglas como /book/<id> según capítulo URL Management.
            ],
        ],
        */
    ],
    'params' => $params,
    'modules' => [
        'gii' => [
            'class' => 'yii\gii\Module',
            'allowedIPs' => ['127.0.0.1', '::1'],
        ],
    ],
];
