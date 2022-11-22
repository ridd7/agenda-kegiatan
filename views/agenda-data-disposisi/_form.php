<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AgendaDataDisposisi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="agenda-data-disposisi-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_disposisi')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
