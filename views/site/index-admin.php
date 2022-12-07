<?php

use app\models\JadwalRapat;
use app\models\JadwalRapatTempat;
use app\models\User;
use kartik\grid\GridView;
use kartik\widgets\DateTimePicker;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Beranda'; ?>

<div class="container-fluid">
    <div class="row">
        <?php if ($role == "admin_sistem") { ?>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $model_user,
                    'text' => 'Jumlah Pengguna',
                    'icon' => 'fas fa-user',
                ]) ?>

            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $rapat,
                    'text' => 'Jumlah Kegiatan Rapat',
                    'icon' => 'fas fa-file',
                    'theme' => 'success'
                ]) ?>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $agenda,
                    'text' => 'Jumlah Kegiatan Rapat',
                    'icon' => 'fas fa-file',
                    'theme' => 'danger'
                ]) ?>
            </div>
        <?php } else { ?>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $agenda,
                    'text' => 'Jumlah Rapat',
                    'icon' => 'fas fa-file',
                ]) ?>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $agenda,
                    'text' => 'Jumlah Rapat',
                    'icon' => 'fas fa-file',
                    'theme' => 'danger'
                ]) ?>
            </div>
        <?php } ?>
    </div>

    <div class="card">
        <div class="card-header" style="background-color: #F06292;">
            <h3 class=" card-title text-white"><b>Sekretariat</b></h3>
            <div class="card-tools">
                <!-- Collapse Button -->
                <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            </div>
            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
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
                    'columns' => [
                        [
                            'class' => 'kartik\grid\SerialColumn',
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/background.png")'],
                            'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Nama Rapat',
                            'filterOptions' => ['style' => 'background-image: url("img/background.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/background.png")'],
                            'attribute' => 'nama_rapat',
                            'contentOptions' => ['style' => ' text-align: center !important;background-image: url("img/background2.png")'],
                        ],
                        [
                            'header' => 'Waktu Mulai',
                            'filterOptions' => ['style' => 'background-image: url("img/background.png")'],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/background.png")'],
                            'filter' => DateTimePicker::widget([
                                'model' => $searchModel,
                                'attribute' => 'waktu_mulai',
                                'pluginOptions' => [
                                    'format' => 'd-m-yyyy hh:ii',
                                    'autoclose' => true,

                                ]
                            ]),
                            'value' => function ($model) {
                                return date('l, d/m/Y H:i', $model->waktu_mulai);
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Waktu Selesai',
                            'filterOptions' => ['style' => 'background-image: url("img/background.png")'],
                            'filter' => DateTimePicker::widget([
                                'model' => $searchModel,
                                'attribute' => 'waktu_selesai',
                                'pluginOptions' => [
                                    'format' => 'd-m-yyyy hh:ii',
                                    'autoclose' => true,

                                ]
                            ]),
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/background.png")'],
                            'attribute' => 'waktu_selesai',
                            'value' => function ($model) {
                                return date('l, d/m/Y H:i', $model->waktu_selesai);
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],

                        [
                            'header' => 'Lokasi Rapat',
                            'filterOptions' => ['style' => 'background-image: url("img/background.png")'],
                            'filter' => ArrayHelper::map(JadwalRapatTempat::find()->asArray()->all(), 'nama_tempat', 'nama_tempat'),
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['prompt' => ''],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/background.png")'],
                            'attribute' => 'nama_tempat',
                            'value' => function ($model) {
                                return $model->tempat->nama_tempat;
                            },
                            'contentOptions' => ['style' => 'width:15%;text-align: center !important;background-image: url("img/background2.png")'],
                        ],


                        [
                            'header' => 'status',
                            'format' => 'raw',
                            'filterOptions' => ['style' => 'background-image: url("img/background.png")'],
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'data' => [1 => 'Diproses', 2 => 'Ditolak', 3 => 'Diterima'],
                                'options' => ['prompt' => ''],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/background.png")'],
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
                                            'class' => 'btn btn-info btn-xs',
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



                    ],
                ]); ?>
            </div>
        </div>
        <!-- /.card-body -->
    </div>
    <div class="card">
        <div class="card-header" style="background-color: #10A19D;">
            <h3 class=" card-title text-white"><b>Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah</b></h3>
            <div class="card-tools">
                <!-- Collapse Button -->
                <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            </div>
            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            The body of the card
        </div>
        <!-- /.card-body -->
    </div>
    <div class="card">
        <div class="card-header" style="background-color: #62B6B7;">
            <h3 class=" card-title text-white"><b>Pemerintahan dan Pembangunan Manusia</b></h3>
            <div class="card-tools">
                <!-- Collapse Button -->
                <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            </div>
            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            The body of the card
        </div>
        <!-- /.card-body -->
    </div>
    <div class="card">
        <div class="card-header" style="background-color: #62B6B7;">
            <h3 class=" card-title text-white"><b>Infrastruktur dan Kewilayahan</b></h3>
            <div class="card-tools">
                <!-- Collapse Button -->
                <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            </div>
            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            The body of the card
        </div>
        <!-- /.card-body -->
    </div>

    <div class="card">
        <div class="card-header" style="background-color: #62B6B7;">
            <h3 class=" card-title text-white"><b>Perekonomian dan Sumber Daya Alam</b></h3>
            <div class="card-tools">
                <!-- Collapse Button -->
                <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            </div>
            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            The body of the card
        </div>
        <!-- /.card-body -->
    </div>

</div>