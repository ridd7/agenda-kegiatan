<?php

use app\models\TodoListSearch;
use yii\bootstrap4\Html;
use yii\grid\GridView;
use Carbon\Carbon;
use yii\helpers\ArrayHelper;
use kartik\date\DatePicker;
/* @var $this yii\web\View */
/* @var $searchModel app\models\TodoListSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

?>
<?php $this->title = 'Daftar Agenda Rapat'; ?>
<div class="mx-auto">
    <div class="card shadow mb-4">
        <div class="card-header py-3" style="background-image: url('img/backgroundxx.png')">
            <h6 class="m-0 font-weight-bold" style="color: white;"><b>Catatan Kegiatan Rapat</b></h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-9 d-flex flex-row">
                    <p>
                        <?= Html::a('<i class="fa fa-pencil-alt"></i>&nbsp;&nbsp;Buat Catatan Agenda Rapat', ['create'], ['class' => 'btn btn-primary']) ?>
                    </p>
                </div>
                <div class="col-sm-12 col-md-3 d-flex flex-row-reverse">
                    <?= $this->render('_search', ['model' => $searchModel]);
                    ?>
                </div>
                <div class="col-sm-6 col-md-3 ">
                    <?= $this->render('_search2', ['model' => $searchModel]);
                    ?>
                </div>
            </div>
            <div class="table-responsive ">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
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
                        [
                            'class' => 'yii\grid\SerialColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        //'id',
                        [
                            'header' => 'Agenda Rapat',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function ($data) {
                                return $data->todo;
                            },
                            'contentOptions' => ['style' => 'text-align: left !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Asal Surat',
                            'headerOptions' => ['style' => 'text-align: center;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function ($data) {
                                return $data->asal_surat;
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'No Surat',
                            'headerOptions' => ['style' => 'width:2%;text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function ($data) {
                                return $data->no_surat;
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'No Surat Bappeda',
                            'headerOptions' => ['style' => 'width:2%;text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function ($data) {
                                return $data->no_surat_bappeda;
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Tempat',
                            'headerOptions' => ['style' => 'width:2%;text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function ($data) {
                                return $data->tempat;
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Nama File',
                            'headerOptions' => ['style' => 'width:10%;text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'format' => 'raw',
                            'value' => function ($data) {
                                if ($data->nama_file) {
                                    return Html::a(
                                        $data->nama_file,
                                        ['todo-list/download',  'id' => $data->id],
                                        ['class' => 'btn btn-success btn-xs', 'target' => '_blank', 'data-pjax' => 0]
                                    );
                                } else {
                                    return 'Tidak ada File';
                                }
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            "attribute" => "Tanggal Acara",
                            'headerOptions' => ['style' => 'width:10%;text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            "value" => function ($data) {
                                if ($data->tgl_deadline == Null) {
                                    return "";
                                } else {
                                    $dt = Carbon::create($data->tgl_deadline);
                                    return $dt->locale('id')->isoFormat('dddd, Do MMMM YYYY');
                                }
                            },
                            'filter' => DatePicker::widget([
                                'model' => $searchModel,
                                'attribute' => 'tgl_deadline',
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'format' => 'yyyy-mm-dd'
                                ]
                            ]),
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Jam',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function ($data) {
                                if ($data->jam == ":") {
                                    return "";
                                } else {
                                    return $data->jam . " WIB";
                                }
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            "attribute" => "Disposisi",
                            'headerOptions' => ['style' => 'width:10%;text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            "value" => function ($data) {
                                $final = '';
                                $before = false;
                                if ($data->disposisi != '') {
                                    $final = $data->disposisi;
                                    $before = true;
                                }

                                if ($data->disposisi2 != '') {
                                    if ($before) {
                                        $final = $final . ', ' . $data->disposisi2;
                                    } else {
                                        $final = $data->disposisi2;
                                        $before = true;
                                    }
                                }

                                if ($data->disposisi3 != '') {
                                    if ($before) {
                                        $final = $final . ', ' . $data->disposisi3;
                                    } else {
                                        $final = $data->disposisi3;
                                        $before = true;
                                    }
                                }

                                if ($data->disposisi4 != '') {
                                    if ($before) {
                                        $final = $final . ', ' . $data->disposisi4;
                                    } else {
                                        $final = $data->disposisi4;
                                        $before = true;
                                    }
                                }

                                if ($data->disposisi5 != '') {
                                    if ($before) {
                                        $final = $final . ', ' . $data->disposisi5;
                                    } else {
                                        $final = $data->disposisi5;
                                    }
                                }
                                return $final;
                                // if ($data->disposisi != '' && $data->disposisi2 == '' && $data->disposisi3 == '' && $data->disposisi4 == '' && $data->disposisi5 == '') {
                                //     return $data->disposisi;
                                // } else if ($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 == '' && $data->disposisi4 == '' && $data->disposisi5 == '') {
                                //     return $data->disposisi . "dan" . $data->disposisi2;
                                // } else if ($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 != '' && $data->disposisi4 == '' && $data->disposisi5 == '') {
                                //     return $data->disposisi . ", " . $data->disposisi2 . "dan " . $data->disposisi3;
                                // } else if ($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 != '' && $data->disposisi4 != '' && $data->disposisi5 == '') {
                                //     return $data->disposisi . ", " . $data->disposisi2 . ", " . $data->disposisi3 . "dan " . $data->disposisi4;
                                // } else if ($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 != '' && $data->disposisi4 != '' && $data->disposisi5 != '') {
                                //     return $data->disposisi . ", " . $data->disposisi2 . ", " . $data->disposisi3 . ", " . $data->disposisi4 . "dan " . $data->disposisi5;
                                // } else if ($data->disposisi == '' && $data->disposisi2 == '' && $data->disposisi3 == '' && $data->disposisi4 == '' && $data->disposisi5 == '') {
                                //     return " ";
                                // } else if ($data->disposisi == '' && $data->disposisi2 != '' && $data->disposisi3 == '' && $data->disposisi4 == '' && $data->disposisi5 == '') {
                                //     return $data->disposisi2;
                                // } else if ($data->disposisi == '' && $data->disposisi2 == '' && $data->disposisi3 != '' && $data->disposisi4 == '' && $data->disposisi5 == '') {
                                //     return $data->disposisi3;
                                // } else if ($data->disposisi == '' && $data->disposisi2 == '' && $data->disposisi3 == '' && $data->disposisi4 != '' && $data->disposisi5 == '') {
                                //     return $data->disposisi4;
                                // } else if ($data->disposisi == '' && $data->disposisi2 == '' && $data->disposisi3 == '' && $data->disposisi4 == '' && $data->disposisi5 != '') {
                                //     return $data->disposisi5;
                                // }
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Catatan',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'value' => function ($data) {
                                return $data->catatan;
                            },
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'class' => 'yii\grid\ActionColumn',
                            'header' => 'Aksi',
                            'template' => '{view} {update} {delete}',

                            'contentOptions' => ['style' => 'width : 150px; text-align: center !important;background-image: url("img/background2.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                            'buttons' => [
                                'view' => function ($url, $model) {
                                    return Html::a('', $url, ['class' => 'btn btn-outline-success btn-sm fa fa-eye', 'title' => 'Lihat']);
                                },
                                'update' => function ($url, $model) {
                                    return Html::a('', $url, ['class' => "btn btn-outline-primary btn-sm fa fa-edit", 'title' => 'Ubah']);
                                },
                                'delete' => function ($url, $model) {
                                    return Html::a('', $url, ['class' => 'btn btn-outline-danger btn-sm fa fa-trash-alt', 'title' => 'Hapus', 'data-method' => 'POST', 'data-pjax' => '0', 'data-confirm' => 'Apakah Anda Akan Menghapus ?']);
                                }
                            ]
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>