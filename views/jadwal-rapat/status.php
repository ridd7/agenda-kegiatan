<?php

use kartik\widgets\DateTimePicker;
use kartik\widgets\Select2;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Modal;
use yii\helpers\ArrayHelper;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="agenda-kegiatan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'status')->widget(Select2::classname(), [
                'name' => 'status',
                'data' => [2=>'Ditolak'  , 3=> 'Diterima'],
                'options' => ['placeholder' => 'Ubah Status'],

            ])
            ?>


    <?php ActiveForm::end(); ?>