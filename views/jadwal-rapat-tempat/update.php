<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatTempat $model */

$this->title = 'Update Jadwal Rapat Tempat: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapat Tempats', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="jadwal-rapat-tempat-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
