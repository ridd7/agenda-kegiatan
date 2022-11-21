<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PegawaiGolongan $model */

$this->title = 'Update Pegawai Golongan: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Pegawai Golongans', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="pegawai-golongan-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>