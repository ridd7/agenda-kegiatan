<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\widgets\DateTimePicker;
use app\models\JadwalRapatTempat;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="jadwal-rapat-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_kegiatan')->textInput() ?>

    <?= $form->field($model, 'nama_rapat')->textInput(['maxlength' => true]) ?>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'waktu_mulai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Jam Mulai Sewa'],
                'pluginOptions' => [
                    'autoclose' => true
                    ]
                    ])->label('Tanggal Mulai') ?>

       </div>
        <div class="col-md-6">
        <?= $form->field($model, 'waktu_selesai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Jam Selesai Sewa'],
                'pluginOptions' => [
                    'autoclose' => true
                    ]
                    ])->label('Tanggal Selesai') ?>
       </div>
    </div>

    <div class = 'row'>
        <div class = "col-md-9">
        <?= $form->field($tempat_rapat, 'nama_tempat')->widget(Select2::classname(), [
        'name' => 'nama_tempat',
        'data' => ArrayHelper::map(
            JadwalRapatTempat::find()->all(),
            'nama_tempat',
            function ($model) {
                return $model['nama_tempat'];
            }
        ),
        'options' => ['placeholder' => 'Pilih Ruangan Rapat'],

    ])
    ?>
        </div>

        <div class = "col-md-3">
        <?= $form->field($model, 'jumlah_peserta')->textInput() ?>
        </div>
    </div>




    <?= $form->field($model, 'catatan')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->textInput() ?>



    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>