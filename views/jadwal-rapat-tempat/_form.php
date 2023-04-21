<?php

use app\models\DataSubUnit;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatTempat $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="jadwal-rapat-tempat-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_tempat')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'maks_peserta')->textInput() ?>

    <?= $form->field($model, 'id_sub_unit')->widget(Select2::classname(), [
        'name' => 'sub_unit',
        'data' => ArrayHelper::map(
            DataSubUnit::find()->all(),
            'id',
            'sub_unit'
        ),
        'options' => ['placeholder' => 'Pilih Bidang'],

    ])
    ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>