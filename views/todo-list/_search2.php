<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;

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
        <?php echo DatePicker::widget([
            'model' => $model,
            'attribute' => 'tgl_deadline',
            'options' => ['placeholder' => 'Masukkan Tanggal Acara'],
            'pluginOptions' => [
                'autoClose' => true,
                'format' => 'yyyy-mm-dd '
            ]
        ]);
        ?>

        <div class="form-group">
            <?= Html::submitButton('Cari', ['class' => 'btn btn-primary', 'style' => 'margin-right: 10px']) ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>