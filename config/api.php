<?php
$params = array_merge(
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'agenda_rapat_api',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'modules' => [
        'v1' => [
            'basePath' => '@app/modules/v1',
            'class' => 'app\modules\v1\Module'
        ],
    ],
    'components' => [
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
            'defaultRoles' => ['guest'],
        ],
        'saveFile' => [
            'class' => 'app\helpers\SaveFile',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'loginUrl' => null,
            'enableAutoLogin' => false,
            'enableSession' => false,
        ],

        'jwt' => [
            'class' => \bizley\jwt\Jwt::class,
            'signer' => \bizley\jwt\Jwt::HS512,
            'signingKey' => '@app/console/key/lembur.key',
            // 'signer' => \bizley\jwt\Jwt::RS256,
            // 'signingKey' => '@app/console/key/lembur.key',
            // 'verifyingKey' => '@app/console/key/lembur_public.key',
            'validationConstraints' => function (\bizley\jwt\Jwt $jwt) {
                $config = $jwt->getConfiguration();
                return [
                    new \Lcobucci\JWT\Validation\Constraint\SignedWith($config->signer(), $config->signingKey()),
                    new \Lcobucci\JWT\Validation\Constraint\LooseValidAt(
                        new \Lcobucci\Clock\SystemClock(new \DateTimeZone(\Yii::$app->timeZone)),
                        new \DateInterval('PT10S')
                    ),
                ];
            }
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'request' => [
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ]
        ],
        'response' => [
            'format' => yii\web\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            // 'enableStrictParsing' => true,
            'showScriptName' => false,
            // 'rules' => [
            //     [
            //         'pluralize' => false,
            //         'class' => 'yii\rest\UrlRule',
            //         'controller' => 'v1/auth',
            //     ],
            //     [
            //         'pluralize' => false,
            //         'class' => 'yii\rest\UrlRule',
            //         'controller' => 'v1/data-satuan',
            //     ],
            //     [
            //         'pluralize' => false,
            //         'class' => 'yii\rest\UrlRule',
            //         'controller' => 'v1/t90-sotk-sub-unit',
            //     ],
            //     [
            //         'pluralize' => false,
            //         'class' => 'yii\rest\UrlRule',
            //         'controller' => 'v1/musrenbang-usulan-riwayat',
            //     ],
            //     [
            //         'pluralize' => false,
            //         'class' => 'yii\rest\UrlRule',
            //         'controller' => 'v1/musrenbang-file-usulan',
            //     ],
            //     [
            //         'pluralize' => false,
            //         'class' => 'yii\rest\UrlRule',
            //         'controller' => 'v1/t90-sub-kegiatan',
            //     ],
            // ]
        ],
    ],

    'params' => $params,
];
