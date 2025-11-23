<?php

use kartik\widgets\DateTimePicker;
use kartik\widgets\FileInput;
use kartik\widgets\Select2;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */
/* @var $model2 yii\base\DynamicModel */
/* @var $file_agenda app\models\AgendaFile */
/* @var $sub_unit integer */
?>

<style>
    .required label:after {
        content:" *";
        color:red;
    }
</style>

<div class="agenda-kegiatan-form">

<?php $form = ActiveForm::begin([
    'fieldConfig' => [
        'labelOptions' => ['class' => 'required'],
    ],
]); ?>

    <?= $form->field($model, 'nama_rapat')->textarea(['rows' => 1]) ?>

    <?= $form->field($model2, 'tgl_kegiatan')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Tanggal Kegiatan'],
        'pluginOptions' => [
            'format' => 'dd-mm-yyyy hh:ii',
            'autoclose' => true,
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
        'data' => ArrayHelper::map(\app\models\AgendaDataDisposisi::find()->where(['id_sub_unit' => $sub_unit])->all(), 'id', 'nama_disposisi'),
        'theme' => Select2::THEME_KRAJEE,
        'options' => [
            'placeholder' => 'Disposisi',
            'id' => 'disposisi',
            'multiple' => true
        ],
    ]) ?>

    <?= $form->field($model, 'no_surat_bappeda')->textarea(['rows' => 1]) ?>

    <?= $form->field($model, 'catatan')->textarea(['rows' => 1]) ?>

    <?php if (!$model->isNewRecord) {
        $file = [];
        $json_file = [];
        $json_file[] = [
            'filetype' => $file_agenda->mime_type,
            'type' => ($file_agenda->mime_type == 'application/pdf') ? 'pdf' :
                    (($file_agenda->mime_type == 'video/mp4' || $file_agenda->mime_type == 'video/3gpp') ? 'video' : 'image'),
            'caption' => $file_agenda->nama_file_asli,
            'key' => $file_agenda->id,
        ];
    } ?>

    <?= $form->field($file_agenda, 'nama_file_asli')->widget(FileInput::classname(), [
        'options' => ['accept' => 'application/pdf'],
        'pluginOptions' => [
            'deleteUrl' => '?r=agenda-kegiatan/hapus-berkas-ajax',
            'initialPreview' => (!$model->isNewRecord && $file_agenda->nama_file ? Yii::$app->FileAgenda->getPresignedUrl($file_agenda->nama_file) : ''),
            'initialPreviewConfig' => (!$model->isNewRecord && $file_agenda->nama_file ? $json_file : []),
            'showCancel' => false,
            'initialPreviewAsData' => true,
            'overwriteInitial' => false,
            'showUpload' => false,
            'showRemove' => true,
            'browseLabel' => 'Cari File',
        ]
    ])->label('Upload File') ?>

    <?php if (!Yii::$app->request->isAjax) { ?>
        <div class="form-group">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', [
                'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'
            ]) ?>
        </div>
    <?php } ?>

<?php ActiveForm::end(); ?>

</div>
