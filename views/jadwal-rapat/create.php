<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */

$this->title = 'Create Jadwal Rapat';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapats', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-rapat-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
