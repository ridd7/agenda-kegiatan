<?php

use app\models\AgendaDataDisposisi;
use app\models\PegawaiBidang;
use app\models\PegawaiGolongan;
use app\models\PegawaiJabatan;
use kartik\select2\Select2;
use app\models\AuthItem;
use app\models\DataSubUnit;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;


/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($pegawai, 'nama_pegawai')->textInput(['maxlength' => true]) ?>

    <?php if ($model->isNewRecord) { ?>
        <?= $form->field($model, 'password_hash')->passwordInput()->label('Password') ?>
    <?php } ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($pegawai, 'id_sub_unit')->widget(Select2::classname(), [
        'name' => 'sub_unit',
        'data' => ArrayHelper::map(
            DataSubUnit::find()->all(),'id','sub_unit'
        ),
        'options' => ['placeholder' => 'Pilih Bidang'],

    ])
    ?>

    <?php echo '<label class="control-label">Penugasan</label>'; ?>
    <?php echo Select2::widget([
        'name' => 'drops',
        'data' => ArrayHelper::map(
            AuthItem::find()->where(['IS NOT', 'description', null])->all(),
            'name',
            function ($model) {
                return $model['description'];
            }
        ),
        'value' => $role ? $role : '',

        'options' => [
            'placeholder' => 'Pilih Penugasan',
        ],
    ])
    ?>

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
        <?= Html::submitButton($model->isNewRecord ? 'Simpan' : 'Ubah', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>