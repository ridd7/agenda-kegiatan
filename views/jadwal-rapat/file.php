<?php

use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatTempat;
use app\models\Pegawai;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use kartik\widgets\DateTimePicker;
use yii\bootstrap4\Modal;
use yii2ajaxcrud\ajaxcrud\CrudAsset;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
CrudAsset::register($this);
?>

<div class="box box-primary table-responsive">
                <?= GridView::widget([
                    'id' => 'crud-datatable',
                    'pjax' => true,
                    'dataProvider' => $provider,
                    'columns' => [
                        [
                            'class' => 'kartik\grid\SerialColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Nama File',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'files.nama_file_asli',
                            'value' => function($model){
                                return $model->files->nama_file_asli;
                            },
                            'contentOptions' => ['style' => 'width:15%; text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Keterangan',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'keterangan',
                            'contentOptions' => ['style' => 'width:15%; text-align: center !important;background-image: url("img/background2.png")'],
                        ],


                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'width:10%; text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'contentOptions' => ['style' => ' text-align: center !important;background-image: url("img/background2.png")'],
                            'urlCreator' => function ($action, JadwalRapat $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            },
                            'noWrap' => 'true',
                            'template' => '{view} {update} {delete} {file}',
                            'buttons' => [
                                'view' => function ($url, $model, $key) {
                                    $id = Yii::$app->user->id;
                                    $role = Yii::$app->manajemen->getPenugasan();
                                    if ($id == $model->created_by || $role == 'subbag_umum') {
                                        return Html::a(
                                            '<i class="fa fa-fas fa-eye"></i> ',
                                            Url::toRoute(['jadwal-rapat/view', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-outline-success ',
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                                'title' => Yii::t('yii2-ajaxcrud', 'View'),
                                            ]
                                        );
                                    } else {
                                        return '';
                                    }
                                },

                                'update' => function ($url, $model, $key) {
                                    $id = Yii::$app->user->id;
                                    $role = Yii::$app->manajemen->getPenugasan();
                                    if ($id == $model->created_by && $model->status != 4 || $role == 'subbag_umum' && $model->status != 4) {
                                        return Html::a(
                                            '<i class="fa fa-fas fa-pen"></i> ',
                                            Url::toRoute(['jadwal-rapat/update', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-outline-primary ',
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                                'title' => Yii::t('yii2-ajaxcrud', 'Update'),
                                            ]
                                        );
                                    } else {
                                        return '';
                                    }
                                },

                                'delete' => function ($url, $model, $key) {
                                    $id = Yii::$app->user->id;
                                    $role = Yii::$app->manajemen->getPenugasan();
                                    if ($id == $model->created_by && $model->status != 4 || $role == 'subbag_umum' && $model->status != 4) {
                                        return Html::a(
                                            '<i class="fa fa-fas fa-trash"></i> ',
                                            Url::toRoute(['jadwal-rapat/delete', 'id' => $model->id]),
                                            [
                                                'role' => 'modal-remote', 'title' => Yii::t('yii2-ajaxcrud', 'Delete'), 'class' => 'btn btn-sm btn-outline-danger',
                                                'data-confirm' => false,
                                                'data-method' => false, // for overide yii data api
                                                'data-request-method' => 'post',
                                                'data-toggle' => 'tooltip',
                                                'data-confirm-title' => Yii::t('yii2-ajaxcrud', 'Delete'),
                                                'data-confirm-message' => Yii::t('yii2-ajaxcrud', 'Delete Confirm')
                                            ]
                                        );
                                    } else {
                                        return '';
                                    }
                                },

                                'file' => function ($url, $model, $Key) {
                                    $x = $model->status;
                                    $id = Yii::$app->user->id;
                                    $role = Yii::$app->manajemen->getPenugasan();
                                    if ($id == $model->created_by && $x == 4 || $role == 'subbag_umum' && $x == 4) {
                                        return Html::a(
                                            '<i class="fa fa-fas fa-file"></i> Tambah File Pendukung',
                                            Url::toRoute(['jadwal-rapat/upload', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-outline-info ',
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                                'title' => 'Tambah File Pendukung',
                                            ]
                                        );
                                    } else {
                                        return '';
                                    }
                                }

                            ],

                        ],

                    ],
                ]); ?>
</div>