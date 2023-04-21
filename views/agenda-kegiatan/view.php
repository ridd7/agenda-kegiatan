<?php

use app\models\AgendaFile;
use yii\helpers\Html;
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
                'format' => 'raw',
                'attribute' => 'File',
                'value' => function ($model) {
                    $file_ = '';
                    $file = AgendaFile::find()->where(['id_kegiatan' => $model->id])->all();
                    if ($file) {
                        foreach ($file as $file) {
                            $url = Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' .$file->nama_file);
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