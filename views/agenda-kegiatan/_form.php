<?php

use kartik\widgets\DateTimePicker;
use kartik\widgets\Select2;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="agenda-kegiatan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_rapat')->textarea(['rows' => 1]) ?>

    <?= $form->field($model2, 'tgl_kegiatan')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Tanggal Kegiatan'],
                'pluginOptions' => [
                    'autoclose' => true
                ]
            ])->label('Tanggal Kegiatan') ?>

    <?= $form->field($model, 'tempat')->textInput(['maxlength' => true]) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'no_surat')->textarea(['rows' => 1]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'asal_surat')->textarea(['rows' => 1]) ?>
        </div>
    </div>

    <?= $form->field($model2, 'disposisi')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(\app\models\AgendaDataDisposisi::find()->All(), 'id', 'nama_disposisi'),
                'theme' => Select2::THEME_KRAJEE,
                'options' => [
                    'placeholder' => 'Pilih Disposisi..',
                    'id' => 'disposisi', 
                    'multiple' => true
                ],
                'pluginOptions' => [
                    'tags' => true,
                    'tokenSeparators' => [',', ' '],
                ],
            ]) ?>

    <?= $form->field($model, 'no_surat_bappeda')->textarea(['rows' => 1]) ?>

    <?= $form->field($model, 'catatan')->textarea(['rows' => 1]) ?>

  
	<?php if (!Yii::$app->request->isAjax){ ?>
	  	<div class="form-group">
	        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
	    </div>
	<?php } ?>

    <?php ActiveForm::end(); ?>
    
</div>


