<?php

use yii\helpers\Html;
use yii\helpers\Url;

return [

    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
    ],

    [
        'enableSorting' => false,
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nama_file_asli',
    ],
    [
        'enableSorting' => false,
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'keterangan',
    ],

    [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'noWrap' => 'true',
        'template' => '{view} {delete}',
        'vAlign' => 'middle',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'buttons' => [
            'view' => function ($url, $model, $key) {
                $urlto = Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $model->nama_file);
                return Html::a(
                    '<i class="fa fa-fas fa-eye"></i>Lihat File',
                    $urlto,
                    ['class' => 'btn btn-sm btn-outline-success', 'target' => '_blank', 'data-pjax' => 0, 'title' => 'Lihat File']
                );
            },
        ],
        'updateOptions' => ['role' => 'modal-remote', 'title' => Yii::t('yii2-ajaxcrud', 'Update'), 'data-toggle' => 'tooltip', 'class' => 'btn btn-sm btn-outline-primary'],
        'deleteOptions' => [
            'role' => 'modal-remote', 'title' => Yii::t('yii2-ajaxcrud', 'Delete'), 'class' => 'btn btn-sm btn-outline-danger',
            'data-confirm' => false,
            'data-method' => false, // for overide yii data api
            'data-request-method' => 'post',
            'data-toggle' => 'tooltip',
            'data-confirm-title' => Yii::t('yii2-ajaxcrud', 'Delete'),
            'data-confirm-message' => Yii::t('yii2-ajaxcrud', 'Delete Confirm')
        ],
    ],

];
