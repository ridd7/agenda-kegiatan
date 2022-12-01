<?php

use app\models\AgendaDisposisi;
use mdm\admin\components\Helper;
use yii\helpers\Html;
use yii\helpers\Url;

return [

    [
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],

    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nama_rapat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'tgl_kegiatan',
        'enableSorting' => false,
        'value' => function ($model) {
            return date('d/m/Y H:i:s', $model->tgl_kegiatan);
        },
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'tempat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'no_surat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'asal_surat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'no_surat_bappeda',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'Disposisi',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
        'value' => function ($model) {
            $disposisi_ = '';
            $disposisi = AgendaDisposisi::findAll(['id_agenda' =>  $model->id]);
            if ($disposisi) {
                foreach ($disposisi as $disposisi) {
                    $disposisi_ .= "- " . $disposisi->disposisi->nama_disposisi;
                }
                return $disposisi_;
            } else {
                return 'Tidak Ada Disposisi';
            }
        }
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'catatan',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'created_by',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'updated_by',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'created_at',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'updated_at',
    // ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'dropdown' => false,
        'noWrap' => 'true',
        'template' => Helper::filterActionColumn('{view} {update} {delete} {change}'),
        'vAlign' => 'middle',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'buttons' => [
            'change' => function ($url, $model, $key) {
                return Html::a(
                    '<i class="fas fa-eye"></i> ',
                    Url::toRoute(['agenda-kegiatan/ubah', 'id' => $model->id]),
                    [
                        'class' => ' btn btn-sm btn-outline-warning',
                        'title' => "Gunakan Ruang Rapat",
                        'role' => 'modal-remote',
                        'data-toggle' => 'tooltip'
                    ]
                );
            },
        ],
        'viewOptions' => ['role' => 'modal-remote', 'title' => Yii::t('yii2-ajaxcrud', 'View'), 'data-toggle' => 'tooltip', 'class' => 'btn btn-sm btn-outline-success'],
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
