<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PegawaiJabatan $model */

$this->title = 'Update Pegawai Jabatan: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Pegawai Jabatans', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="pegawai-jabatan-update">

    <?= $this->render('_form', [
        'model' => $model,
        'role' => $role

    ]) ?>

</div>