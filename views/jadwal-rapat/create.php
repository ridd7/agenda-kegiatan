<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */

$this->title = 'Create Jadwal Rapat';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapats', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-rapat-create">


    <?= $this->render('_form', [
        'model' => $model,
        'tempat_rapat' => $tempat_rapat,
        'konsumsi' => $konsumsi,
        'model_hidden' => $model_hidden,
        'model_makanan' => $model_makanan,
    ]) ?>

</div>
