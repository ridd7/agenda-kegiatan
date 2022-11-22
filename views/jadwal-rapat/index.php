<?php

use app\models\JadwalRapat;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Jadwal Penggunaan Ruang Rapat';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-rapat-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>
    <div class="mx-auto">
        <div class="card shadow mb-4">
            <div class="card-header py-3" style="background-image: url('img/backgroundxx.png')">
                <h6 class="m-0 font-weight-bold" style="color: white;"><b><?= Html::encode($this->title) ?></b></h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-9 d-flex flex-row">
                        <p>
                            <?= Html::a('Tambah Penggunaan Ruang Rapat', ['create'], ['class' => 'btn btn-primary']) ?>
                        </p>
                    </div>
                </div>
                <div class="table-responsive ">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'pager' => [
                            'class' => \yii\bootstrap4\LinkPager::class
                        ],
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
                                'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                            ],
                            [
                                'header' => 'Waktu Mulai',
                                'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                                'attribute' => 'waktu_mulai',
                                'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                            ],

                            [
                                'header' => 'Waktu Selesai',
                                'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                                'attribute' => 'waktu_selesai',
                                'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                            ],
                            [
                                'header' => 'Jumlah Peserta',
                                'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                                'attribute' => 'jumlah_peserta',
                                'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                            ],
                            [
                                'header' => 'Lokasi Rapat',
                                'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                                'attribute' => 'id_tempat',
                                'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                            ],
                            [
                                'header' => 'status',
                                'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                                'attribute' => 'status',
                                'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                            ],

                            [
                                'class' => '\kartik\grid\ActionColumn',
                                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                                'deleteOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-danger'],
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



</div>