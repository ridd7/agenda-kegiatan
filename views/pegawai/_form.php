<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\models\PegawaiBidang;
use app\models\PegawaiJabatan;
use app\models\PegawaiGolongan;

/** @var yii\web\View $this */
/** @var app\models\Pegawai $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="pegawai-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nip')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nama_pegawai')->textInput(['maxlength' => true]) ?>

    <?= $form->field($bidang, 'nama_bidang')->widget(Select2::classname(), [
        'name' => 'bidang',
        'data' => ArrayHelper::map(
            PegawaiBidang::find()->all(),
            'nama_bidang',
            function ($model) {
                return $model['nama_bidang'];
            }
        ),
        'options' => ['placeholder' => 'Pilih Bidang'],

    ])
    ?>

<?= $form->field($golongan, 'nama_golongan')->widget(Select2::classname(), [
        'name' => 'golongan',
        'data' => ArrayHelper::map(
            PegawaiGolongan::find()->all(),
            'nama_golongan',
            function ($model) {
                return $model['nama_golongan'];
            }
        ),
        'options' => ['placeholder' => 'Pilih Golongan'],

    ])->label('Nama Golongan');
    ?>

<?= $form->field($jabatan, 'nama_jabatan')->widget(Select2::classname(), [
        'name' => 'jabatan',
        'data' => ArrayHelper::map(
            PegawaiJabatan::find()->all(),
            'nama_jabatan',
            function ($model) {
                return $model['nama_jabatan'];
            }
        ),
        'options' => ['placeholder' => 'Pilih Jabatan'],

    ])
    ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
