<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\TodoListSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mx-auto">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <div class="row">
        <?= $form->field($model, 'cari')->textInput([
            'style' => 'background-color: #fff !important;',
            'placeholder' => "Cari..."
        ])->label(false) ?>

        <div class="form-group">
            <?= Html::submitButton('Cari', ['class' => 'btn btn-primary', 'style' => 'margin-right: 10px']) ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>