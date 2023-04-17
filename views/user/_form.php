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
use kartik\depdrop\DepDrop;
use yii\helpers\Url;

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
    <?php if ($roles == "admin_sistem") {
        echo $form->field($pegawai, 'id_sub_unit')->widget(Select2::classname(), [
            'name' => 'sub_unit',
            'data' => ArrayHelper::map(
                DataSubUnit::find()->all(),
                'id',
                'sub_unit'
            ),
            'options' => ['placeholder' => 'Pilih Bidang', 'id' => 'id-skpd'],

        ]);

        echo '<label class="control-label">Penugasan</label>';
        echo Select2::widget([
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
        ]);

        echo $form->field($pegawai, 'id_bidang')->widget(DepDrop::classname(), [
            'pluginOptions' => [
                'depends' => ['id-skpd'],
                'placeholder' => 'Pilih Bidang',
                'url' => Url::to(['/user/sub-bidang'])
            ],
            'options' => ['placeholder' => 'Pilih Bidang', 'id' => 'sub_bidang'],

        ]);


        echo $form->field($pegawai, 'id_golongan')->widget(Select2::classname(), [
            'name' => 'golongan',
            'data' => ArrayHelper::map(
                PegawaiGolongan::find()->all(),
                'id',
                'nama_golongan',
            ),
            'options' => ['placeholder' => 'Pilih Golongan'],

        ])->label('Nama Golongan');


        echo $form->field($pegawai, 'id_jabatan')->widget(DepDrop::classname(), [
            'pluginOptions' => [
                'depends' => ['id-skpd'],
                'placeholder' => 'Pilih Jabatan',
                'url' => Url::to(['/user/sub-jabatan'])
            ],
            'options' => ['placeholder' => 'Pilih Jabatan', 'id' => 'sub_jabatan'],

        ]);
    } else {
        $sub_unit = Yii::$app->manajemen->getIDSKPD();

        echo $form->field($pegawai, 'id_bidang')->widget(Select2::classname(), [
            'name' => 'bidang',
            'data' => ArrayHelper::map(
                PegawaiBidang::find()->where(['id_sub_unit' => $sub_unit])->all(),
                'id',
                'nama_bidang',
            ),
            'options' => ['placeholder' => 'Pilih Bidang'],

        ]);


        echo $form->field($pegawai, 'id_golongan')->widget(Select2::classname(), [
            'name' => 'golongan',
            'data' => ArrayHelper::map(
                PegawaiGolongan::find()->all(),
                'id',
                'nama_golongan',
            ),
            'options' => ['placeholder' => 'Pilih Golongan'],

        ])->label('Nama Golongan');


        echo $form->field($pegawai, 'id_jabatan')->widget(Select2::classname(), [
            'name' => 'jabatan',
            'data' => ArrayHelper::map(
                PegawaiJabatan::find()->where(['id_sub_unit' => $sub_unit])->all(),
                'id',
                'nama_jabatan',
            ),
            'options' => ['placeholder' => 'Pilih Jabatan'],

        ]);
    }
    ?>


    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Simpan' : 'Ubah', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>