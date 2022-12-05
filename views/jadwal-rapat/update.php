<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */

$this->title = 'Update Jadwal Rapat: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapats', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="jadwal-rapat-update">


    <?= $this->render('_form', [
        'model' => $model,
        'tempat_rapat' => $tempat_rapat,
        'model_makanan' => $model_makanan,
        'file_rapat' => $file_rapat,
        'file_rapats' => $file_rapats,

    ]) ?>

</div>