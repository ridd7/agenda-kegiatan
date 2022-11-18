<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PegawaiBidang $model */

$this->title = 'Create Pegawai Bidang';
$this->params['breadcrumbs'][] = ['label' => 'Pegawai Bidangs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pegawai-bidang-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
