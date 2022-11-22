<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatTempat $model */

$this->title = 'Create Jadwal Rapat Tempat';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapat Tempats', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-rapat-tempat-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
