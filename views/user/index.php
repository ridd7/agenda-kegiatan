<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use yii\bootstrap4\Modal;
use yii\web\View;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Data Pengguna';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php
Modal::begin([
    'options'=>[
        'tabindex' => false,
    ],
    'title' => '<h3>Tambah Pengguna</h3>',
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
    'title' => '<h3>Ubah Pengguna</h3>',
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
    'title' => '<h3>Ubah Password</h3>',
    'id' => 'changeopen',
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
                        <?= Html::button('<i class="fa fa-pencil-alt"></i>  Tambah Pengguna', ['value' => Url::to('index.php?r=user/create'), 'class' => 'btn btn-primary', 'id' => 'modalButton']) ?>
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
                            'header' => 'Username',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'username',
                            'contentOptions' => ['style' => 'width:30%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Nama Pegawai',
                            'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'attribute' => 'nama_pegawai',
                            'value' => function ($model) {
                                if (!$model->id_pegawai) {
                                    return NULL;
                                } else {
                                    return $model->pegawaii->nama_pegawai;
                                }
                            },
                            'contentOptions' => ['style' => 'width:30%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'deleteOptions' => ['title' => 'Hapus Data', 'class' => 'btn btn-sm btn-outline-danger'],
                            'updateOptions' => ['title' => 'Ubah Data', 'class' => 'btn btn-sm btn-outline-success '],
                            'viewOptions' => ['title' => 'Ubah Data', 'class' => 'btn btn-sm btn-outline-primary '],
                            'buttons' => [
                                'update' => function ($url, $model, $key) {
                                    $t = 'index.php?r=user/update&id=' . $model->id;
                                    return Html::button('', ['value' => Url::to($t), 'title' => 'Update User', 'class' => 'btn btn-outline-success btn-sm fa fa-edit editButton']);
                                },
                                'change' => function ($url, $model, $key) {
                                    $t = 'index.php?r=user/ubah&id=' . $model->id;
                                    return Html::button('<i class="fa fa-key"></i>', ['value' => Url::to($t), 'title' => 'Ubah Password', 'class' => 'btn btn-outline-warning btn-sm  changeButton']);
                                },

                            ],
                            'template' => '{view} {update} {change} {delete}',
                            'urlCreator' => function ($action, User $model, $key, $index, $column) {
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
JS;
$this->registerJs($js, View::POS_END);

?>