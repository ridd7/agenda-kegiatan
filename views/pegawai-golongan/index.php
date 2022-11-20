<?php

use app\models\PegawaiGolongan;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PegawaiGolonganSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Daftar Golongan';
$this->params['breadcrumbs'][] = $this->title;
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
                        <?= Html::a('<i class="fa fa-pencil-alt"></i>&nbsp;&nbsp;Tambah Golongan', ['create'], ['class' => 'btn btn-primary']) ?>
                    </p>
                </div>
            </div>
            <div class="table-responsive ">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => [
                        'class' => 'table table-striped table-bordered detail-view',
                    ],
                    'options' => [
                        'class' => 'table-responsive',
                    ],
                    'pager' => [
                        'class' => \yii\bootstrap4\LinkPager::class
                    ],
                    'columns' => [
                        ['class' => 'kartik\grid\SerialColumn',
                        'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                        'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                    ],
                        [
                            'header' => 'Nama Golongan',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' =>'nama_golongan',
                            'contentOptions' => ['style' => 'width:40%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Nama Pangkat',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' =>'nama_pangkat',
                            'contentOptions' => ['style' => 'width:40%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'deleteOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-danger'],
                            'updateOptions' => ['title' => 'Ubah Data', 'class' => 'btn btn-sm btn-outline-success '],
                            'viewOptions' => ['title' => 'Ubah Data', 'class' => 'btn btn-sm btn-outline-primary '],
                            'urlCreator' => function ($action, PegawaiGolongan $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            }
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>