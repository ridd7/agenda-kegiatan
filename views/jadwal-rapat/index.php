<?php

use app\models\JadwalRapat;
use app\models\Pegawai;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use yii\bootstrap4\Modal;
use yii2ajaxcrud\ajaxcrud\CrudAsset;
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
        <div class="card-header py-3" style="background-image: url('img/backgroundxx.png')">
            <h6 class="m-0 font-weight-bold" style="color: white;"><b><?= Html::encode($this->title) ?></b></h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-9 d-flex flex-row">
                    <p>
                        <?= Html::a('<i class="fa fa-pencil-alt"></i>Sewa Ruang Rapat', Url::toRoute(['jadwal-rapat/create']), [
                            'class' => 'btn btn-primary',
                            'title' => "Sewa Rapat",
                            'role' => 'modal-remote',
                            'data-toggle' => 'tooltip'
                        ]) ?>
                    </p>
                </div>
            </div>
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
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Nama Rapat',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nama_rapat',
                            'contentOptions' => ['style' => 'width:15%; text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Waktu Mulai',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'waktu_mulai',
                            'value' => function ($model) {
                                return date('Y-m-d H:i:s', $model->waktu_mulai);
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Waktu Selesai',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'waktu_selesai',
                            'value' => function ($model) {
                                return date('Y-m-d H:i:s', $model->waktu_selesai);
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Jumlah Peserta',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'jumlah_peserta',
                            'contentOptions' => ['style' => 'width:10%; text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Lokasi Rapat',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'tempat.nama_tempat',
                            'contentOptions' => ['style' => 'width:10%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Pemohon',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'created_by',
                            'value' => function ($model) {
                                $user = User::findOne(['id' => $model->created_by]);
                                $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
                                return $pegawai->nama_pegawai;
                            },
                            'contentOptions' => ['style' => 'width:10%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'status',
                            'format' => 'raw',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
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
                                    } else if ($model->status == 3){
                                        return Html::a('Diterima', Url::toRoute(['jadwal-rapat/ubah-status', 'id' => $model->id]), [
                                            'class' => 'btn btn-success btn-xs',
                                            'title' => "Ubah Status",
                                            'role' => 'modal-remote',
                                            'data-toggle' => 'tooltip'
                                        ]);
                                    }
                                } elseif ($role == 'bidang_bappeda') {
                                    if ($model->status = 1) {
                                        return Html::a(
                                            'Diproses',
                                            Url::toRoute(['#']),
                                            [
                                                'class' => 'btn btn-primary btn-xs disabled',
                                                'title' => "Ubah Status",
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                            ]
                                        );
                                    } elseif ($model->status = 0) {
                                        return Html::a('Diterima', ['#'], ['class' => 'btn btn-success btn-xs disabled', 'data-pjax' => 0, 'disabled' => true]);
                                    } else {
                                        return Html::a('Ditolak', ['#'], ['class' => 'btn btn-danger btn-xs disabled', 'data-pjax' => 0, 'disabled' => true]);
                                    }
                                }
                            },
                            'contentOptions' => ['style' => 'width:5%; text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'width:10%; text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'deleteOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-danger'],
                            'viewOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-primary'],
                            'updateOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-success'],
                            'contentOptions' => ['style' => ' text-align: center !important;background-image: url("img/background2.png")'],
                            'urlCreator' => function ($action, JadwalRapat $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            }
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
    // $('#modalButton').on('click', function () {
    //     $('#modalsopen').modal('show')
    //             .find('#modalContent')
    //             .load($(this).attr('value'));
    // });

    $('.changeButton').on('click', function () {
        $('#changeopen').modal('show')
                .find('#modalContent')
                .load($(this).attr('value'));
    });

    $('.editButton').on('click', function () {
        $('#openview').modal('show')
                .find('#modalContent')
                .load($(this).attr('value'));
    });

    $('.viewButton').on('click', function () {
        $('#viewdata').modal('show')
                .find('#modalContent')
                .load($(this).attr('value'));
    });
JS;
$this->registerJs($js, View::POS_END);

?>