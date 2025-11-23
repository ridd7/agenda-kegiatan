<?php
/**
 * View: upload-bahan.php
 * Upload bahan dengan keterangan WAJIB
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->registerCss("
    .upload-loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }
    
    .upload-loading-content {
        background: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    
    .upload-spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #285430;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .required-label::after {
        content: ' *';
        color: #e74c3c;
        font-weight: bold;
    }
");

$this->registerJs("
    $('#upload-bahan-form').on('beforeSubmit', function() {
        // Validasi keterangan wajib diisi
        var keterangan = $('#dynamicmodel-keterangan').val().trim();
        if (!keterangan) {
            alert('Keterangan wajib diisi!');
            $('#dynamicmodel-keterangan').focus();
            return false;
        }
        
        // Tampilkan loading
        $('.upload-loading-overlay').css('display', 'flex');
        return true;
    });
    
    // Hide loading saat modal close
    $('.modal').on('hidden.bs.modal', function() {
        $('.upload-loading-overlay').hide();
    });
");
?>

<!-- Loading Overlay -->
<div class="upload-loading-overlay">
    <div class="upload-loading-content">
        <div class="upload-spinner"></div>
        <h4 style="color: #285430; margin: 0;">Mengupload File...</h4>
        <p style="margin-top: 10px; color: #666;">Mohon tunggu, jangan tutup halaman ini</p>
    </div>
</div>

<div class="upload-bahan-form">

<?php $form = ActiveForm::begin([
    'id' => 'upload-bahan-form',
    'options' => ['enctype' => 'multipart/form-data']
]); ?>

<div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #285430;">
    
    <!-- File Input -->
    <div style="margin-bottom: 20px;">
        <label class="required-label" style="font-weight: 600; color: #2c3e50; display: block; margin-bottom: 8px;">
            <i class="fas fa-file-pdf" style="color: #e74c3c;"></i> File Bahan (PDF Only)
        </label>
        <?= $form->field($fileModel, 'file')
            ->fileInput([
                'accept' => '.pdf',
                'class' => 'form-control',
                'required' => true
            ])
            ->label(false)
            ->hint('Maksimal 10 MB', ['style' => 'font-size: 12px; color: #6c757d;']) ?>
    </div>

    <!-- Keterangan Input - WAJIB -->
    <div>
        <label class="required-label" style="font-weight: 600; color: #2c3e50; display: block; margin-bottom: 8px;">
            <i class="fas fa-tag"></i> Keterangan File
        </label>
        <?= $form->field($fileModel, 'keterangan')
            ->textInput([
                'placeholder' => 'Contoh: Materi Presentasi Rapat, Laporan Keuangan Q3, Proposal Kegiatan, dll',
                'maxlength' => 255,
                'class' => 'form-control',
                'required' => true
            ])
            ->label(false)
            ->hint('Wajib diisi', ['style' => 'font-size: 12px; color: #e74c3c; font-weight: 500;']) ?>
    </div>

</div>

<?php ActiveForm::end(); ?>

</div>