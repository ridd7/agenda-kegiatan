<?php

use yii\bootstrap4\Html;
use yii\bootstrap4\ActiveForm;
use kartik\date\DatePicker;
use yii\web\Request;

use Carbon\Carbon;
use kartik\widgets\FileInput;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\TodoList */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mx-0">
    <div class="card shadow mb-4">
        <div class="card-header py-3" style='color: white;background-image: url("img/backgroundxx.png")'>
            <h6 class="m-0 font-weight-bold" style="color: white;"><b>Catatan Kegiatan Rapat</b></h6>
        </div>
        <div class="card-body" style="background-image: url('img/background2.png');color: black">

            <?php if (!$model->isNewRecord) {
                $file = [];
                $json_file = [];
                $json_file[] = [
                    'filetype' => $model->mime_type, 'type' => ($model->mime_type == 'application/pdf') ? 'pdf' : (($model->mime_type == 'video/mp4' ||  $model->mime_type == 'video/3gpp') ? 'video' : 'image'), 'caption' =>  $model->nama_file, 'key' =>  $model->id,
                ];
            }


            ?>

            <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

            <?= $form->field($model, 'todo')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'asal_surat')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'no_surat')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'no_surat_bappeda')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'tempat')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'nama_file')->widget(FileInput::classname(), [
                'options' => ['accept' => 'application/pdf'],
                'pluginOptions' => [
                    'deleteUrl' => '?r=todo-list/hapus-berkas-ajax',
                    'initialPreview' => (!$model->isNewRecord && $model->nama_file ? Url::base(TRUE) . '/uploads/' . $model->nama_file : []),
                    'initialPreviewConfig' => (!$model->isNewRecord && $model->nama_file ? $json_file : []),
                    'showCancel' => false,
                    'initialPreviewAsData' => true,
                    'overwriteInitial' => false,
                    'showUpload' => false,
                    'showRemove' => true,
                    'browseLabel' => 'Cari File',
                ]
            ])->label('Upload File');
            ?>

            <?php echo '<label class="control-label">Waktu Acara</label>' ?>
            <br>
            <?php
            echo DatePicker::widget([
                'name' => 'dp_2',
                'model' => $model,
                'attribute' => 'tgl_deadline',
                'type' => DatePicker::TYPE_COMPONENT_PREPEND,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd'
                ]
            ]);
            ?>

            <br>
            <div class="row mx-0">
                <?php
                $a = ['00' => '00', '01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15', '16' => '16', '17' => '17', '16' => '16', '17' => '17', '18' => '18', '19' => '19', '20' => '20', '21' => '21', '22' => '22', '23' => '23'];
                $b = ['00' => '00', '01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15', '16' => '16', '17' => '17', '16' => '16', '17' => '17', '18' => '18', '19' => '19', '20' => '20', '21' => '21', '22' => '22', '23' => '23', '24' => '24', '25' => '25', '26' => '26', '27' => '27', '28' => '28', '29' => '29', '30' => '30', '31' => '31', '32' => '32', '33' => '33', '34' => '34', '35' => '35', '36' => '36', '37' => '37', '38' => '38', '39' => '39', '40' => '40', '41' => '41', '42' => '42', '43' => '43', '44' => '44', '45' => '45', '46' => '46', '47' => '47', '48' => '48', '49' => '49', '50' => '50', '51' => '51', '52' => '52', '53' => '53', '54' => '54', '55' => '55', '56' => '56', '57' => '57', '58' => '58', '59' => '59'];


                echo $form->field($model, 'hours')->dropDownList($a, ['value' => $model->isNewRecord ? '' : substr($model->jam, 0, 2), 'prompt' => 'Pilih Jam']);
                echo $form->field($model, 'minutes')->dropDownList($b, ['value' => $model->isNewRecord ? '' : substr($model->jam, 3, 5), 'prompt' => 'Pilih Menit']);
                ?>
            </div>

            <?php $bidang = ['Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah' => 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah', 'Kabid Pemerintahan dan Pembangunan Manusia' => 'Kabid Pemerintahan dan Pembangunan Manusia', 'Kabid Perekonomian dan Sumber Daya Alam' => 'Kabid Perekonomian dan Sumber Daya Alam', 'Kabid Infrastruktur dan Kewilayahan' => 'Kabid Infrastruktur dan Kewilayahan', 'Sekretaris' => 'Sekretaris'];
            echo $form->field($model, 'disposisi')->dropdownList($bidang, ['prompt' => 'Pilih Disposisi'])
            ?>

            <?php $bidang = ['Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah' => 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah', 'Kabid Pemerintahan dan Pembangunan Manusia' => 'Kabid Pemerintahan dan Pembangunan Manusia', 'Kabid Perekonomian dan Sumber Daya Alam' => 'Kabid Perekonomian dan Sumber Daya Alam', 'Kabid Infrastruktur dan Kewilayahan' => 'Kabid Infrastruktur dan Kewilayahan', 'Sekretaris' => 'Sekretaris'];
            echo $form->field($model, 'disposisi2')->dropdownList($bidang, ['prompt' => 'Pilih Disposisi'])
            ?>

            <?php $bidang = ['Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah' => 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah', 'Kabid Pemerintahan dan Pembangunan Manusia' => 'Kabid Pemerintahan dan Pembangunan Manusia', 'Kabid Perekonomian dan Sumber Daya Alam' => 'Kabid Perekonomian dan Sumber Daya Alam', 'Kabid Infrastruktur dan Kewilayahan' => 'Kabid Infrastruktur dan Kewilayahan', 'Sekretaris' => 'Sekretaris'];
            echo $form->field($model, 'disposisi3')->dropdownList($bidang, ['prompt' => 'Pilih Disposisi'])
            ?>

            <?php $bidang = ['Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah' => 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah', 'Kabid Pemerintahan dan Pembangunan Manusia' => 'Kabid Pemerintahan dan Pembangunan Manusia', 'Kabid Perekonomian dan Sumber Daya Alam' => 'Kabid Perekonomian dan Sumber Daya Alam', 'Kabid Infrastruktur dan Kewilayahan' => 'Kabid Infrastruktur dan Kewilayahan', 'Sekretaris' => 'Sekretaris'];
            echo $form->field($model, 'disposisi4')->dropdownList($bidang, ['prompt' => 'Pilih Disposisi'])
            ?>

            <?php $bidang = ['Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah' => 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah', 'Kabid Pemerintahan dan Pembangunan Manusia' => 'Kabid Pemerintahan dan Pembangunan Manusia', 'Kabid Perekonomian dan Sumber Daya Alam' => 'Kabid Perekonomian dan Sumber Daya Alam', 'Kabid Infrastruktur dan Kewilayahan' => 'Kabid Infrastruktur dan Kewilayahan', 'Sekretaris' => 'Sekretaris'];
            echo $form->field($model, 'disposisi5')->dropdownList($bidang, ['prompt' => 'Pilih Disposisi'])
            ?>


            <?= $form->field($model, 'catatan')->textInput(['maxlength' => true]) ?>

            <br>
            <div class="form-group">
                <div class="row text-center">
                    <div class="col text-center mr-5 ml-5">
                        <?= Html::submitButton('Simpan', ['class' => 'btn btn-primary btn-block']) ?>
                    </div>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>