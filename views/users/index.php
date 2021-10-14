<?php

use yii\bootstrap4\Html;
use yii\grid\GridView;
//use kartik\grid\GridView;
/* @var $this yii\web\View */
/* @var $searchModel app\models\UsersSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

?>
<div class="mx-auto">
    <div class="card shadow mb-4">
        <div class="card-header py-3" style="background-image: url('img/backgroundxx.png')">
            <h6 class="m-0 font-weight-bold" style="color: black;"><b>Pengguna</b></h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-8 d-flex flex-row">
                    <p>
                        <?= Html::a('Buat User', ['create'], ['class' => 'btn btn-success']) ?>
                    </p>
                </div>
                <div class="col-sm-12 col-md-4 d-flex flex-row-reverse">
                    <?= $this->render('_search', ['model' => $searchModel]);
                    ?>
                </div>
            </div>
            <?php echo GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => [
                        'class' => 'table table-bordered',
                ],
                'options' => [
                    'class' => 'table-responsive', 
                ],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    //'id',
                    [
                        'attribute' => 'Role',
                        'value' => 'role.role_name',
                        'contentOptions' => ['style' => 'text-align: center !important;'],
                        'headerOptions' => ['style' => 'text-align: center !important;'],
                    ],
                    
                    [
                        'header' => 'Username',
                        'headerOptions' => ['style' => 'text-align: center !important;'],
                        'value' => function($data){
                            return $data->username;
                        },
                        'contentOptions' => ['style' => 'text-align: center !important;'],
                    ],
                    [
                        'header' => 'Email',
                        'headerOptions' => ['style' => 'text-align: center !important;'],
                        'value' => function($data){
                            return $data->email;
                        },
                        'contentOptions' => ['style' => 'text-align: center !important;'],
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Aksi',
                        'template' => '{view}{update}{delete}',
                        'contentOptions' => ['style' => 'text-align: center !important;'],
                        'headerOptions' => ['style' => 'text-align: center !important;'],
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('', $url, ['class' => 'btn btn-success btn-sm fa fa-eye', 'style' => 'margin-right:5px']);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('', $url, ['class' => "btn btn-primary btn-sm fa fa-edit", 'style' => 'margin-right:5px']);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('', $url, ['class' => 'btn btn-danger btn-sm fa fa-trash-alt', 'data-method' => 'POST', 'data-pjax' => '0', 'data-confirm' => 'Apakah Anda Akan Menghapus ?']);
                            }
                        ]
                    ],
                ],
            ]); ?>
        </div>
    </div>

</div>