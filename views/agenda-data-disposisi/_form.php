<?php

use app\models\DataSubUnit;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AgendaDataDisposisi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="agenda-data-disposisi-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_disposisi')->textInput(['maxlength' => true]) ?>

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
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>