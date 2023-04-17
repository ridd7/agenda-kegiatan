<?php

use app\models\DataSubUnit;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PegawaiJabatan $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="pegawai-jabatan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_jabatan')->textInput(['maxlength' => true]) ?>

    <?php if ($role == "admin_sistem") {
        echo $form->field($model, 'id_sub_unit')->widget(Select2::classname(), [
            'name' => 'sub_unit',
            'data' => ArrayHelper::map(
                DataSubUnit::find()->all(),
                'id',
                'sub_unit'
            ),
            'options' => ['placeholder' => 'Pilih Asal SKPD'],

        ]);
    };
    ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Simpan' : 'Ubah', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>