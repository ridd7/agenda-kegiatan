<?php

return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'schemaMap' => [
                'mysql' => SamIT\Yii2\MariaDb\Schema::class
            ],
            'dsn' => 'mysql:host=localhost;dbname=yii2',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
        ],
        'FileAgenda' => [
            'class' => 'bevin1984\MinioClient',
            'key' => '',
            'secret' => '',
            'bucket' => 'test-data',
            'region' => '',
            'endpoint' => 'http://127.0.0.1:9000',

        ],
        'mailer' => [
            /*
                change from swiftmailer to symphony mailer
                https://symfony.com/doc/5.4/mailer.html
                https://github.com/yiisoft/yii2-symfonymailer
                https://github.com/yiisoft/mailer-symfony
            */
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@common/mail',
            'useFileTransport' => false,
            'transport' => [
                'scheme' => 'smtp',
                'host' => '',
                'username' => '',
                'password' => '',
                'port' => 0,
                'options' => ['ssl' => true],
            ],
        ],
    ],
];
