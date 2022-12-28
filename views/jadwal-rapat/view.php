<?php

use app\models\JadwalRapatFile;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapats', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="jadwal-rapat-view">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'nama_rapat',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],

            ],

            [
                'header' => 'Lokasi Rapat',
                'attribute' => 'nama_tempat',
                'value' => function ($model) {
                    return $model->tempat->nama_tempat;
                },
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],

            [
                'attribute' => 'waktu_mulai',
                'value' => function ($model) {
                    return date('l, Y-m-d H:i', $model->waktu_mulai);
                },
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],

            [
                'attribute' => 'waktu_selesai',
                'value' => function ($model) {
                    return date('l, Y-m-d H:i', $model->waktu_selesai);
                },
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],

            [
                'header' => 'Jumlah Peserta',
                'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                'attribute' => 'jumlah_peserta',
                'value' => function ($model) {
                    return $model->jumlah_peserta . " Orang";
                },
                'contentOptions' => ['style' => ' text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'header' => 'Sumber Anggaran',
                'filterOptions' => ['style' => 'background-image: url("img/backgroundxx.png")'],
                'headerOptions' => ['style' => 'text-align: center !important;color: white;background-image: url("img/backgroundxx.png")'],
                'attribute' => 'sumber_anggaran',
                'value' => function ($model) {
                    foreach($model->konsumsi as $konsum){
                        return $konsum->sumber_dana;
                    }

                },
                'contentOptions' => ['style' => ' text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'format' => 'raw',
                'attribute' => 'konsumsi',
                'value' => function ($model) {
                    $konsum_ = '';
                    foreach ($model->konsumsi as $konsum) {
                        $konsum_ .= $konsum->nama_makanan . ' = ' . $konsum->harga_satuan . '<br>';
                    }
                    return $konsum_;
                },
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],

            [
                'attribute' => 'total',
                'format' => ['currency', 'IDR'],
                'value' => function ($model) {
                    $konsum_ = 0;
                    $harga = 1;
                    foreach ($model->konsumsi as $konsum) {
                        $harga = $konsum->harga_satuan * $model->jumlah_peserta;
                        $konsum_ += $harga;
                    }
                    return $konsum_;
                },
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],

            [
                'format' => 'raw',
                'attribute' => 'File',
                'value' => function ($model) {
                    $file_ = '';
                    $file = JadwalRapatFile::find()->where(['jadwal_rapat_id' => $model->id])->all();
                    if ($file) {
                        foreach ($file as $file) {
                            $url = Yii::$app->FileAgenda->getPresignedUrl($file->nama_file);
                            $file_ .= Html::a(
                                $file->nama_file_asli,
                                $url,
                                ['class' => 'btn btn-success btn-xs', 'target' => '_blank', 'data-pjax' => 0]
                            ) . "<br>";
                        }
                        return $file_;
                    } else {
                        return 'Tidak Ada File';
                    }
                },
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],

            [
                'attribute' => 'catatan',

                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                'value' => function ($model) {
                    if ($model->status == 1) {
                        return Html::a('Diproses', Url::toRoute(['#']), [
                            'class' => 'btn btn-primary btn-xs disabled',
                            'title' => "Ubah Status",
                            'role' => 'modal-remote',
                            'data-toggle' => 'tooltip'
                        ]);
                    } else if ($model->status == 2) {
                        return Html::a('Ditolak', Url::toRoute(['#']), [
                            'class' => 'btn btn-danger btn-xs disabled',
                            'title' => "Ubah Status",
                            'role' => 'modal-remote',
                            'data-toggle' => 'tooltip'
                        ]);
                    } else if ($model->status == 3) {
                        return Html::a('Diterima', Url::toRoute(['#']), [
                            'class' => 'btn btn-success btn-xs disabled',
                            'title' => "Ubah Status",
                            'role' => 'modal-remote',
                            'data-toggle' => 'tooltip'
                        ]);
                    }else if ($model->status == 4) {
                        return Html::a('Selesai Dilaksanakan', Url::toRoute(['#']), [
                            'class' => 'btn btn-info btn-xs disabled',
                            'title' => "Ubah Status",
                            'role' => 'modal-remote',
                            'data-toggle' => 'tooltip'
                        ]);
                    }
                }
            ],

        ],
    ]) ?>

</div>