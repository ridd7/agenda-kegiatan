<?php

use app\models\PegawaiBidang;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use yii\bootstrap4\Modal;
use yii\web\View;

/** @var yii\web\View $this */
/** @var app\models\PegawaiBidangSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Daftar Bidang';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php
Modal::begin([
    'options'=>[
        'tabindex' => false,
    ],
    'title' => '<h3>Tambah Bidang</h3>',
    'id' => 'modalsopen',
    'size' => "modal-lg",
]);
echo "<div id='modalContent'></div>";
Modal::end();

?>
<?php
Modal::begin([
    'options'=>[
        'tabindex' => false,
    ],
    'title' => '<h3>Ubah Bidang</h3>',
    'id' => 'openview',
    'size' => "modal-lg",
]);
echo "<div id='modalContent'></div>";
Modal::end();

?>

<?php
Modal::begin([
    'options'=>[
        'tabindex' => false,
    ],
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
            <div class="row">
                <div class="col-sm-12 col-md-9 d-flex flex-row">
                    <p>
                        <?= Html::button('<i class="fa fa-pencil-alt"></i>Tambah Bidang', ['value' => Url::to('index.php?r=pegawai-bidang/create'), 'class' => 'btn btn-primary', 'id' => 'modalButton']) ?>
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
                            'header' => 'Nama Bidang',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nama_bidang',
                            'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Asal SKPD',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function($model){
                                return $model->subUnit->sub_unit;
                            },
                            'contentOptions' => ['style' => 'width:60%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        
                        [
                            'noWrap' => true,
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'deleteOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-danger'],
                            'buttons' => [
                                'update' => function ($url, $model, $key) {
                                    $t = 'index.php?r=pegawai-bidang/update&id=' . $model->id;
                                    return Html::button('', ['value' => Url::to($t), 'title' => 'Ubah Bidang', 'class' => 'btn btn-outline-success btn-sm fa fa-edit editButton']);
                                },
                                'view' => function ($url, $model, $key) {
                                    $t = 'index.php?r=pegawai-bidang/view&id=' . $model->id;
                                    return Html::button('', ['value' => Url::to($t), 'title' => 'Lihat Detail', 'class' => 'btn btn-outline-primary btn-sm fa fa-eye viewButton']);
                                },

                            ],
                            'urlCreator' => function ($action, PegawaiBidang $model, $key, $index, $column) {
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
    $('#modalButton').on('click', function () {
        $('#modalsopen').modal('show')
                .find('#modalContent')
                .load($(this).attr('value'));
    });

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