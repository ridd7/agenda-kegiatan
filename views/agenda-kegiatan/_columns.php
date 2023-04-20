<?php

use app\models\AgendaDataDisposisi;
use app\models\AgendaDisposisi;
use app\models\AgendaFile;
use Carbon\Carbon;
use kartik\grid\GridView;
use kartik\widgets\DatePicker;
use kartik\widgets\DateTimePicker;
use mdm\admin\components\Helper;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

return [

    [
        'filterOptions' => ['style' => 'background-color:#285430'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],

    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nama_rapat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'width:20%;text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'header' => 'Tanggal Kegiatan',
        'attribute' => 'tgl_kegiatan',
        'filter' => DatePicker::widget([
            'model' => $searchModel,
            'attribute' => 'tgl_kegiatan',
            'pjaxContainerId' => 'crud-datatable-pjax',
            'pluginOptions' => [
                'data-pjax' => 0,
                'autoclose' => true,
                'format' => 'yyyy-mm-dd'
            ],

            'options' => [
                'data-pjax' => 0,
                'autocomplete' => "off"
            ],
        ]),

        'enableSorting' => false,
        'value' => function ($model) {
            $tanggal = $model->tgl_indo(date('N-Y-m-d', $model->tgl_kegiatan));
            return $tanggal;
        },
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'width:10%;text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'header' => 'Jam Kegiatan',
        'filter' => false,
        'attribute' => 'tgl_kegiatan',
        'enableSorting' => false,
        'value' => function ($model) {
            return date('H:i', $model->tgl_kegiatan);
        },
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'width:5%;text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'tempat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'no_surat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'asal_surat',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'no_surat_bappeda',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'enableSorting' => false,
        'attribute' => 'disposisi',
        'filter' => ArrayHelper::map(AgendaDataDisposisi::find()->where(['id_sub_unit' => $sub_unit])->asArray()->all(), 'nama_disposisi', 'nama_disposisi'),
        'filterType' => GridView::FILTER_SELECT2,
        'filterWidgetOptions' => [
            'options' => ['prompt' => ''],
            'pluginOptions' => ['allowClear' => true],
        ],
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
        'value' => function ($model) {
            $disposisi = AgendaDisposisi::findAll(['id_agenda' =>  $model->id]);
            if ($disposisi) {
                foreach ($model->disposisi as $disposisi) {
                    $disposisi_[] = $disposisi->disposisis->nama_disposisi;
                }
                return implode(', ', $disposisi_);
            } else {
                return 'Tidak Ada Disposisi';
            }
        }
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'catatan',
        'enableSorting' => false,
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
    ],

    [
        'format' => 'raw',
        'attribute' => 'File',
        'value' => function ($model) {
            $file_ = '';
            $file = AgendaFile::find()->where(['id_kegiatan' => $model->id])->all();
            if ($file) {
                foreach ($file as $file) {
                    if (Yii::$app->manajemen->getNamaSKPD() != "Badan Perencanaan Pembangunan Daerah") {
                        $url = Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file);
                    } else {
                        $url = Yii::$app->FileAgenda->getPresignedUrl($file->nama_file);
                    }
                    $file_ .= Html::a(
                        $file->nama_file_asli,
                        $url,
                        ['class' => 'btn btn-success btn-xs', 'target' => '_blank', 'data-pjax' => 0]
                    ) . "<br>";
                }
                return $file_;
            } else {
                return 'Tidak Ada File';
            }
        },
        'filterOptions' => ['style' => 'background-color:#285430'],
        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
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
        'filterOptions' => ['style' => 'background-color:#285430'],
        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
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
                    '<i class="fas fa-paper-plane"></i> ',
                    Url::toRoute(['agenda-kegiatan/ubah', 'id' => $model->id]),
                    [
                        'class' => ' btn btn-sm btn-outline-info',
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
