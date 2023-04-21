<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PegawaiBidang $model */

$this->title = 'Update Pegawai Bidang: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Pegawai Bidangs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="pegawai-bidang-update">

    <?= $this->render('_form', [
        'model' => $model,
        'role' => $role,

    ]) ?>

</div>