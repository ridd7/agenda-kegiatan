<?php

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
            'nama_rapat',
            [
                'attribute' => 'waktu_mulai',
                'value' => function ($model) {
                    return date('Y-m-d H:i:s', $model->waktu_mulai);
                }
            ],
            [
                'attribute' => 'waktu_selesai',
                'value' => function ($model) {
                    return date('Y-m-d H:i:s', $model->waktu_selesai);
                }
            ],
            'id_tempat',
            [
                'attribute' => 'jumlah_peserta',
                'value' => function ($model) {
                    return $model->jumlah_peserta . ' Orang';
                }
            ],
            'catatan:ntext',
            [
                'attribute' => 'status',
                'format' => 'raw',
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
                    }
                }
            ],

        ],
    ]) ?>

</div>