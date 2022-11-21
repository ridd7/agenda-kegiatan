<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PegawaiGolongan $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="pegawai-golongan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_golongan')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nama_pangkat')->textInput(['maxlength' => true]) ?>


    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Simpan' : 'Ubah', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>