<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */
?>
<div class="agenda-kegiatan-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nama_rapat:ntext',
            'tgl_kegiatan',
            'tempat',
            'no_surat:ntext',
            'asal_surat:ntext',
            'no_surat_bappeda:ntext',
            'catatan:ntext',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
