<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<?php \dominus77\sweetalert2\Alert::widget(['useSessionFlash' => true]); ?>

<div class="jadwal-rapat-form">

    <?php $form = ActiveForm::begin([
        'id' => 'upload-hasil-form',
        'options' => ['enctype' => 'multipart/form-data']
    ]); ?>

    <div class="section-card">
        <div class="section-header">
            <i class="fas fa-file-upload"></i> Upload Dokumen Hasil Rapat
        </div>

        <div class="file-upload-row">
            <label class="file-upload-label">File Absensi</label>
            <?= $form->field($file_absensi, 'file_absensi[]')->fileInput([
                'multiple' => true,
                'accept' => '.pdf,.doc,.docx,.xls,.xlsx',
            ])->label(false) ?>
        </div>

        <div class="file-upload-row">
            <label class="file-upload-label">File Video Rapat</label>
            <?= $form->field($file_video, 'file_video[]')->fileInput([
                'multiple' => true,
                'accept' => 'video/*',
            ])->label(false) ?>
        </div>

        <div class="file-upload-row">
            <label class="file-upload-label">File Notulensi</label>
            <?= $form->field($file_notulensi, 'file_notulensi[]')->fileInput([
                'multiple' => true,
                'accept' => '.pdf,.doc,.docx',
            ])->label(false) ?>
        </div>

        <div class="file-upload-row">
            <label class="file-upload-label">Deskripsi Hasil Rapat</label>
            <?= $form->field($model, 'deskripsi_hasil_rapat')->textarea([
                'rows' => 5,
                'style' => 'resize: vertical;',
                'placeholder' => 'Tuliskan ringkasan hasil rapat...'
            ])->label(false) ?>
        </div>
    </div>


    <?php ActiveForm::end(); ?>
</div>
