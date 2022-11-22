<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapats', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="jadwal-rapat-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'id_kegiatan',
            'waktu_mulai',
            'waktu_selesai',
            'id_tempat',
            'jumlah_peserta',
            'catatan:ntext',
            'status',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at',
            'nama_rapat',
        ],
    ]) ?>

</div>
