<?php

use app\models\Pegawai;
use app\models\PegawaiBidang;
use app\models\PegawaiGolongan;
use app\models\PegawaiJabatan;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use kartik\select2\Select2;
use yii\bootstrap4\Modal;
use yii\helpers\ArrayHelper;
use yii\web\View;

/** @var yii\web\View $this */
/** @var app\models\PegawaiSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Daftar Pegawai';
$this->params['breadcrumbs'][] = $this->title;

Modal::begin([
    'id' => 'viewdata',
    'size' => "modal-lg",
]);
echo "<div id='modalContent'></div>";
Modal::end();

?>
<div class="mx-auto">
    <div class="card shadow mb-4">
        <div class="card-header py-3" style="background-image: url('img/backgroundxx.png')">
            <h6 class="m-0 font-weight-bold" style="color: white;"><b><?= Html::encode($this->title) ?></b></h6>
        </div>
        <div class="card-body">

            <div class="table-responsive ">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => \yii\bootstrap4\LinkPager::class
                    ],
                    'floatHeader' => true,
                    'columns' => [
                        [
                            'class' => 'kartik\grid\SerialColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'NIP',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nip',
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Nama Pegawai',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nama_pegawai',
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Asal SKPD',
                            // 'attribute' => 'nama_skpd',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function($model){
                               if($model->subUnit->sub_unit){
                                return $model->subUnit->sub_unit;
                               }else{
                                return '';
                               }
                            },
                            'contentOptions' => ['style' => 'width:20%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Nama Bidang',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'filter' => ArrayHelper::map(PegawaiBidang::find()->asArray()->all(), 'nama_bidang', 'nama_bidang'),
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['prompt' => ''],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nama_bidang',
                            'value' => function ($model) {
                                return $model->bidang->nama_bidang;
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Nama Jabatan',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nama_jabatan',
                            'value' => function ($model) {
                                return $model->jabatan->nama_jabatan;
                            },
                            'filter' => ArrayHelper::map(PegawaiJabatan::find()->asArray()->all(), 'nama_jabatan', 'nama_jabatan'),
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['prompt' => ''],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Nama Golongan',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nama_golongan',
                            'value' => function ($model) {
                                return $model->golongan->nama_golongan;
                            },
                            'filter' => ArrayHelper::map(PegawaiGolongan::find()->asArray()->all(), 'nama_golongan', 'nama_golongan'),
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['prompt' => ''],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'deleteOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-danger'],
                            'buttons' => [
                                'view' => function ($url, $model, $key) {
                                    $t = 'index.php?r=pegawai/view&id=' . $model->id;
                                    return Html::button('', ['value' => Url::to($t), 'title' => 'Lihat Detail', 'class' => 'btn btn-outline-primary btn-sm fa fa-eye viewButton']);
                                },

                            ],
                            'template' => '{view}',
                            'urlCreator' => function ($action, Pegawai $model, $key, $index, $column) {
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
$js = <<< JS

    $('.viewButton').on('click', function () {
        $('#viewdata').modal('show')
                .find('#modalContent')
                .load($(this).attr('value'));
    });
JS;
$this->registerJs($js, View::POS_END);

?>