<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */
?>
<div class="agenda-kegiatan-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'nama_rapat',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'attribute' => 'tgl_kegiatan',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
                'value' => function ($model) {
                    return date('l, Y-m-d H:i', $model->tgl_kegiatan);
                },
            ],
            [
                'attribute' => 'tempat',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'attribute' => 'no_surat',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'attribute' => 'asal_surat',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'attribute' => 'no_surat_bappeda',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],
            [
                'attribute' => 'catatan',
                'contentOptions' => ['style' => 'text-align: center !important;background-image: url("img/background2.png")'],
            ],
        ],
    ]) ?>

</div>
