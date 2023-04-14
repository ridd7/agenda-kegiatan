<?php

use app\models\JadwalRapat;
use app\models\JadwalRapatTempat;
use Carbon\Carbon;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use kartik\widgets\DatePicker;
use yii\bootstrap4\Modal;
use yii2ajaxcrud\ajaxcrud\CrudAsset;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
CrudAsset::register($this);
$this->title = 'Jadwal Penggunaan Ruang Rapat';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php Pjax::begin() ?>


<?php


Modal::begin([
    'title' => '<h3>Sewa Ruang Rapat</h3>',
    'id' => 'modalsopen',
    'size' => "modal-lg",
]);
echo "<div id='modalContent'></div>";
Modal::end();

?>
<?php
Modal::begin([
    'title' => '<h3>Ubah Disposisi</h3>',
    'id' => 'openview',
    'size' => "modal-lg",
]);
echo "<div id='modalContent'></div>";
Modal::end();

?>

<?php
Modal::begin([
    'id' => 'viewdata',
    'size' => "modal-lg",
]);
echo "<div id='modalContent'></div>";
Modal::end();
?>

<div class="jadwal-rapat-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3" style="background-color:#557153">
            <h6 class="m-0 font-weight-bold" style="color: white;"><b><?= Html::encode($this->title) ?></b></h6>
        </div>
        <div class="card-body">

            <div class="box box-primary table-responsive">
                <?= GridView::widget([
                    'id' => 'crud-datatable',
                    'pjax' => true,
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => \yii\bootstrap4\LinkPager::class
                    ],
                    'options' => ['style' => 'width: 2000px;'],
                    'columns' => [
                        [
                            'class' => 'kartik\grid\SerialColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Nama Rapat',
                            'filterOptions' => ['style' => 'background-color:#285430'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'attribute' => 'nama_rapat',
                            'contentOptions' => ['style' => 'width:15%; text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Waktu Mulai',
                            'format' => 'raw',
                            'filterOptions' => ['style' => 'background-color:#285430'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'filter' => DatePicker::widget([
                                'model' => $searchModel,
                                'attribute' => 'waktu_mulai',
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
                            'value' => function ($model) {
                                $tanggal = $model->tgl_indo(date('N-Y-m-d', $model->waktu_mulai));
                                $waktu = date('H:i', $model->waktu_mulai);
                                return $tanggal . '<br> Pukul ' . $waktu;
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Waktu Selesai',
                            'format' => 'raw',
                            'filterOptions' => ['style' => 'background-color:#285430'],
                            'filter' => DatePicker::widget([
                                'model' => $searchModel,
                                'attribute' => 'waktu_selesai',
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
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'attribute' => 'waktu_selesai',
                            'value' => function ($model) {
                                $tanggal = $model->tgl_indo(date('N-Y-m-d', $model->waktu_selesai));
                                $waktu = date('H:i', $model->waktu_selesai);
                                return $tanggal . '<br> Pukul ' . $waktu;
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Lokasi Rapat',
                            'filterOptions' => ['style' => 'background-color:#285430'],
                            'filter' => ArrayHelper::map(JadwalRapatTempat::find()->asArray()->all(), 'nama_tempat', 'nama_tempat'),
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['prompt' => ''],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'attribute' => 'nama_tempat',
                            'value' => function ($model) {
                                return $model->tempat->nama_tempat;
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Pengusul Rapat',
                            'filterOptions' => ['style' => 'background-color:#285430'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'attribute' => 'created_by',
                            'value' => function ($model) {
                                $user = User::findOne(['id' => $model->created_by]);
                                if ($user->id_pegawai) {
                                    return $user->pegawaii->nama_pegawai;
                                } else {
                                    return '';
                                }
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Bidang Pengusul',
                            'filterOptions' => ['style' => 'background-color:#285430'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'attribute' => 'created_by',
                            'value' => function ($model) {
                                $user = User::findOne(['id' => $model->created_by]);
                                if ($user->id_pegawai) {
                                    return $user->pegawaii->bidang->nama_bidang;
                                } else {
                                    return '';
                                }
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'status',
                            'format' => 'raw',
                            'filterOptions' => ['style' => 'background-color:#285430'],
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'data' => [1 => 'Diproses', 2 => 'Ditolak', 3 => 'Diterima'],
                                'options' => ['prompt' => ''],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-color:#285430'],
                            'attribute' => 'status',
                            'value' => function ($model) {
                                $role = Yii::$app->manajemen->getPenugasan();
                                if ($role == 'subbag_umum') {
                                    if ($model->status == 1) {
                                        return Html::a('Diproses', Url::toRoute(['jadwal-rapat/ubah-status', 'id' => $model->id]), [
                                            'class' => 'btn btn-primary btn-xs',
                                            'title' => "Ubah Status",
                                            'role' => 'modal-remote',
                                            'data-toggle' => 'tooltip'
                                        ]);
                                    } else if ($model->status == 2) {
                                        return Html::a('Ditolak', Url::toRoute(['jadwal-rapat/ubah-status', 'id' => $model->id]), [
                                            'class' => 'btn btn-danger btn-xs',
                                            'title' => "Ubah Status",
                                            'role' => 'modal-remote',
                                            'data-toggle' => 'tooltip'
                                        ]);
                                    } else if ($model->status == 3) {
                                        return Html::a('Diterima', Url::toRoute(['jadwal-rapat/ubah-status', 'id' => $model->id]), [
                                            'class' => 'btn btn-success btn-xs',
                                            'title' => "Ubah Status",
                                            'role' => 'modal-remote',
                                            'data-toggle' => 'tooltip'
                                        ]);
                                    } else if ($model->status == 4) {
                                        return Html::a('Selesai Dilaksanakan', Url::toRoute(['jadwal-rapat/ubah-status', 'id' => $model->id]), [
                                            'class' => 'btn btn-info btn-xs ',
                                            'title' => "Ubah Status",
                                            'role' => 'modal-remote',
                                            'data-toggle' => 'tooltip'
                                        ]);
                                    }
                                } elseif ($role == 'bidang_bappeda') {
                                    if ($model->status == 1) {
                                        return Html::a('Diproses', ['#'], ['class' => 'btn btn-primary btn-xs disabled', 'data-pjax' => 0, 'disabled' => true]);
                                    } else if ($model->status == 2) {
                                        return Html::a('Ditolak', ['#'], ['class' => 'btn btn-danger btn-xs disabled', 'data-pjax' => 0, 'disabled' => true]);
                                    } else if ($model->status == 3) {
                                        return Html::a('Diterima', ['#'], ['class' => 'btn btn-success btn-xs disabled', 'data-pjax' => 0, 'disabled' => true]);
                                    } else if ($model->status == 4) {
                                        return Html::a('Selesai Dilaksanakan', ['#'], ['class' => 'btn btn-info btn-xs disabled', 'data-pjax' => 0, 'disabled' => true]);
                                    }
                                }
                            },
                            'contentOptions' => ['style' => 'width:10%; text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'width:10%; text-align: center !important;color: white;background-color:#285430'],
                            'contentOptions' => ['style' => ' text-align: center !important;background-image: url("img/background2.png")'],
                            'urlCreator' => function ($action, JadwalRapat $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            },
                            'noWrap' => 'true',
                            'template' => '{view} {update} {delete} {lihat_file} {file}',
                            'buttons' => [
                                'view' => function ($url, $model, $key) {
                                    $id = Yii::$app->user->id;
                                    $role = Yii::$app->manajemen->getPenugasan();
                                    if ($id == $model->created_by || $role == 'subbag_umum') {
                                        return Html::a(
                                            '<i class="fa fa-fas fa-eye"></i>',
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
                                },

                                'lihat_file' => function ($url, $model, $Key) {
                                    $x = $model->status;
                                    $id = Yii::$app->user->id;
                                    $role = Yii::$app->manajemen->getPenugasan();
                                    if ($id == $model->created_by && $x == 4 || $role == 'subbag_umum' && $x == 4) {
                                        return Html::a(
                                            '<i class="fa fa-fas fa-file"></i> Lihat File',
                                            Url::toRoute(['jadwal-rapat-file/index', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-outline-primary ',
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                                'title' => 'Lihat File',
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
        </div>
    </div>
</div>
<?php
Modal::begin([
    'id' => "ajaxCrudModal",
    'footer' => '',
    'size' => "modal-lg",
]);
Modal::end();
Pjax::end();
$js = <<< JS


JS;
$this->registerJs($js, View::POS_END);

?>