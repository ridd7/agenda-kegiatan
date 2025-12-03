<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\widgets\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */

$this->title = 'Update Jadwal Rapat: ' . $model->nama_rapat;
?>

<div class="jadwal-rapat-update">

    <div class="jadwal-rapat-form">
        
        <?php $form = ActiveForm::begin([
            'id' => 'jadwal-rapat-form',
        ]); ?>

        <!-- Info Rapat -->
        <div class="alert alert-info">
            <strong>Rapat:</strong> <?= Html::encode($model->nama_rapat) ?>
        </div>

        <!-- Waktu Mulai -->
        <div class="form-group">
            <label style="font-weight: 600; color: #285430;">
                <i class="far fa-clock"></i> Waktu Mulai
            </label>
            <?= DateTimePicker::widget([
                'model' => $model,
                'attribute' => 'waktu_mulai',
                'options' => ['placeholder' => 'Pilih waktu mulai...'],
                'value' => $model->waktu_mulai ? date('d-m-Y H:i', $model->waktu_mulai) : '',
                'pluginOptions' => [
                    'format' => 'dd-mm-yyyy hh:ii',
                    'autoclose' => true,
                    'todayHighlight' => true,
                    'startView' => 1,
                    'minView' => 0,
                    'maxView' => 4,
                ]
            ]); ?>
        </div>

        <!-- Waktu Selesai -->
        <div class="form-group">
            <label style="font-weight: 600; color: #285430;">
                <i class="far fa-clock"></i> Waktu Selesai
            </label>
            <?= DateTimePicker::widget([
                'model' => $model,
                'attribute' => 'waktu_selesai',
                'options' => ['placeholder' => 'Pilih waktu selesai...'],
                'value' => $model->waktu_selesai ? date('d-m-Y H:i', $model->waktu_selesai) : '',
                'pluginOptions' => [
                    'format' => 'dd-mm-yyyy hh:ii',
                    'autoclose' => true,
                    'todayHighlight' => true,
                    'startView' => 1,
                    'minView' => 0,
                    'maxView' => 4,
                ]
            ]); ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>

<style>
    .jadwal-rapat-update .form-group label {
        margin-bottom: 8px;
    }
    .jadwal-rapat-update .form-control {
        border-radius: 6px;
    }
    .jadwal-rapat-update .form-control:focus {
        border-color: #285430;
        box-shadow: 0 0 0 0.2rem rgba(40, 84, 48, 0.25);
    }
</style>