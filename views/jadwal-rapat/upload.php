<?php

use app\models\JadwalRapatKonsumsi;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\widgets\DateTimePicker;
use app\models\JadwalRapatTempat;
use kartik\widgets\FileInput;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\widgets\Pjax;
use kartik\number\NumberControl;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */
/** @var yii\widgets\ActiveForm $form */
?>
    <?php $form = ActiveForm::begin(); ?>

    <?php if (is_array($model)) {
        $file = [];
        $json_file = [];

        if (isset($model)) {
            if (!empty($model)) {
                foreach ($model as $model) {
                    $file[] = ($model->nama_file ? Url::base(TRUE) . '/uploads/' . $model->nama_file : []);
                    // $proposal_dasar[] = (Yii::$app->storageUsulan->has($proposal_usulan->nama_file)) ? Url::base().'/data/usulan/'.$proposal_usulan->nama_file : $proposal_usulan->nama_file_asli;
                    $json_file[] = [
                            'filetype' => $model->mime_type, 'type' => ($model->mime_type == 'application/pdf') ? 'pdf' : (($model->mime_type == 'video/mp4' ||  $model->mime_type == 'video/3gpp') ? 'video' : 'image'), 'caption' =>  $model->nama_file, 'key' =>  $model->id,
                        ];
        
                }
            }
        }
    }

    ?>

<?= $form->field($model, 'nama_file_asli[]')->widget(FileInput::classname(), [
    'options' => [
        'multiple' => true,
    ],
    'pluginOptions' => [
        'deleteUrl' => '?r=jadwal-rapat/hapus-berkas-ajax',
        'initialPreview' => (!$model->isNewRecord ? $file : []),
        'initialPreviewConfig' => (!$model->isNewRecord  ? $json_file : []),
        'showCancel' => false,
        'maxFileCount' => 10,
        'initialPreviewAsData' => true,
        'overwriteInitial' => false,
        'showUpload' => false,
        'showRemove' => true,
        'browseLabel' => 'Cari File',
        'dropZoneTitle' => 'Search or Drops File Here'
    ]
])->label(false);

?>

<?php ActiveForm::end(); ?>