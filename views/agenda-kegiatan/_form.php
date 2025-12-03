<?php
/**
 * FILE: views/agenda-kegiatan/_form.php
 * FIXED: 
 * 1. Nama ruang rapat yang benar di kolom Tempat
 * 2. Preserve data form saat validasi gagal
 */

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

// Cek apakah ada jadwal rapat yang sudah tersimpan untuk agenda ini (mode update)
$existingJadwal = null;
if (!$model->isNewRecord) {
    $existingJadwal = \app\models\JadwalRapat::findOne(['id_kegiatan' => $model->id]);
}
?>

<style>
    .required label:after {
        content:" *";
        color:red;
    }
    
    .btn-gunakan-ruang {
        background: linear-gradient(135deg, #10A19D 0%, #0D7C79 100%);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 2px 8px rgba(16, 161, 157, 0.3);
    }
    
    .btn-gunakan-ruang:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 161, 157, 0.5);
        color: white;
    }
    
    .btn-gunakan-ruang:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .ruang-rapat-info {
        background: linear-gradient(135deg, rgba(16, 161, 157, 0.1) 0%, rgba(40, 84, 48, 0.1) 100%);
        padding: 12px 16px;
        border-radius: 8px;
        border-left: 4px solid #10A19D;
        margin-top: 10px;
        display: none;
    }
    
    .ruang-rapat-info.show {
        display: block;
        animation: fadeIn 0.3s;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .info-waktu-rapat {
        background: #e8f5f4;
        padding: 10px 15px;
        border-radius: 6px;
        margin-bottom: 15px;
        border-left: 3px solid #10A19D;
    }
    
    .waiting-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    
    .waiting-box {
        background: white;
        padding: 30px 50px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    }
    
    .waiting-box i {
        font-size: 48px;
        color: #10A19D;
        margin-bottom: 15px;
    }
    
    .waiting-box h5 {
        margin-bottom: 10px;
        color: #333;
    }
    
    .waiting-box p {
        color: #666;
        margin-bottom: 15px;
    }
    
    .spinner-border {
        width: 3rem;
        height: 3rem;
    }
</style>

<div class="agenda-kegiatan-form">

<?php $form = ActiveForm::begin([
    'id' => 'agenda-kegiatan-form',
    'fieldConfig' => [
        'labelOptions' => ['class' => 'required'],
    ],
]); ?>

    <?= $form->field($model, 'nama_rapat')->textarea(['rows' => 1, 'id' => 'nama-rapat-input']) ?>

    <!-- INFO: Waktu di sini untuk AGENDA KEGIATAN -->
    <div class="info-waktu-rapat">
        <small>
            <i class="fas fa-info-circle"></i>
            <strong>Catatan:</strong> Tanggal kegiatan di bawah adalah waktu pelaksanaan agenda. 
            Untuk memilih <strong>waktu booking ruang rapat</strong>, klik tombol "Gunakan Ruang Rapat".
        </small>
    </div>

    <?= $form->field($model2, 'tgl_kegiatan')->widget(DateTimePicker::classname(), [
        'options' => [
            'placeholder' => 'Tanggal Kegiatan',
            'id' => 'tgl-kegiatan-input'
        ],
        'pluginOptions' => [
            'format' => 'dd-mm-yyyy hh:ii',
            'autoclose' => true,
            'todayHighlight' => true,
        ]
    ])->label('Tanggal Kegiatan') ?>
    
    <?= $form->field($model, 'tempat')->textInput(['maxlength' => true, 'id' => 'tempat-kegiatan']) ?>
    
    <!-- TOMBOL GUNAKAN RUANG RAPAT -->
    <div class="form-group" style="margin-top: -10px;">
        <button type="button" class="btn btn-gunakan-ruang" id="btn-gunakan-ruang-rapat">
            <i class="fas fa-door-open"></i>
            Gunakan Ruang Rapat Bappeda
        </button>
        
        <!-- Info ruang yang dipilih -->
        <div class="ruang-rapat-info <?= $existingJadwal ? 'show' : '' ?>" id="ruang-info">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <i class="fas fa-check-circle" style="color: #10A19D;"></i>
                    <strong>Ruang Rapat:</strong> <span id="nama-ruang-terpilih"><?= $existingJadwal ? ($existingJadwal->tempat->nama_tempat ?? '-') : '-' ?></span>
                    <br>
                    <small style="color: #666;">
                        <i class="far fa-clock"></i> 
                        <span id="waktu-ruang-terpilih"><?= $existingJadwal ? (date('d-m-Y H:i', $existingJadwal->waktu_mulai) . ' - ' . date('d-m-Y H:i', $existingJadwal->waktu_selesai)) : '-' ?></span>
                    </small>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger" id="btn-batal-ruang">
                    <i class="fas fa-times"></i> Batalkan
                </button>
            </div>
        </div>
    </div>
    
    <!-- Hidden fields untuk data ruang rapat -->
    <input type="hidden" id="id-tempat-ruang" name="ruang_rapat[id_tempat]" value="<?= $existingJadwal ? $existingJadwal->id_tempat : '' ?>">
    <input type="hidden" id="waktu-mulai-ruang" name="ruang_rapat[waktu_mulai]" value="<?= $existingJadwal ? date('Y-m-d H:i:s', $existingJadwal->waktu_mulai) : '' ?>">
    <input type="hidden" id="waktu-selesai-ruang" name="ruang_rapat[waktu_selesai]" value="<?= $existingJadwal ? date('Y-m-d H:i:s', $existingJadwal->waktu_selesai) : '' ?>">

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
        $json_file = [];
        if ($file_agenda && $file_agenda->nama_file) {
            $json_file[] = [
                'filetype' => $file_agenda->mime_type,
                'type' => ($file_agenda->mime_type == 'application/pdf') ? 'pdf' :
                        (($file_agenda->mime_type == 'video/mp4' || $file_agenda->mime_type == 'video/3gpp') ? 'video' : 'image'),
                'caption' => $file_agenda->nama_file_asli,
                'key' => $file_agenda->id,
            ];
        }
    ?>

    <?= $form->field($file_agenda, 'nama_file_asli')->widget(FileInput::classname(), [
        'options' => ['accept' => 'application/pdf'],
        'pluginOptions' => [
            'deleteUrl' => '?r=agenda-kegiatan/hapus-berkas-ajax',
            'initialPreview' => (!$model->isNewRecord && $file_agenda->nama_file ? [Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $file_agenda->nama_file)] : []),
            'initialPreviewConfig' => (!$model->isNewRecord && $file_agenda->nama_file ? $json_file : []),
            'showCancel' => false,
            'initialPreviewAsData' => true,
            'overwriteInitial' => false,
            'showUpload' => false,
            'showRemove' => true,
            'browseLabel' => 'Cari File',
        ]
    ])->label('Upload File Surat') ?>
    
    <?php } else { ?>
        <?= $form->field($file_agenda, 'nama_file_asli')->widget(FileInput::classname(), [
            'options' => ['accept' => 'application/pdf'],
            'pluginOptions' => [
                'showCancel' => false,
                'showUpload' => false,
                'showRemove' => true,
                'browseLabel' => 'Cari File',
            ]
        ])->label('Upload File Surat') ?>
    <?php } ?>

    <?php if (!Yii::$app->request->isAjax) { ?>
        <div class="form-group">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', [
                'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'
            ]) ?>
        </div>
    <?php } ?>

<?php ActiveForm::end(); ?>

</div>

<!-- Waiting Overlay -->
<div class="waiting-overlay" id="waiting-overlay">
    <div class="waiting-box">
        <i class="fas fa-door-open"></i>
        <h5>Memilih Ruang Rapat...</h5>
        <p>Tab baru telah dibuka untuk memilih ruang rapat.<br>Silakan pilih slot waktu di kalender.</p>
        <div class="spinner-border text-info" role="status">
            <span class="sr-only">Loading...</span>
        </div>
        <br><br>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-cancel-waiting">
            <i class="fas fa-times"></i> Batalkan
        </button>
    </div>
</div>

<?php
// Generate URL dengan parameter yang benar
$dashboardUrl = Url::to(['site/index', 'pilih_ruang' => 1, 'from' => 'agenda'], true);

// Mapping ID tempat ke nama ruang yang BENAR
$roomNamesJson = json_encode([
    1 => 'Ruang Rapat 1',
    2 => 'Ruang Rapat 2', 
    3 => 'Ruang Rapat 3'
]);

$js = <<<JS
(function() {
    'use strict';
    
    console.log('Form agenda JS loaded - FIXED VERSION v2');
    
    const STORAGE_KEY = 'ruang_rapat_selected';
    const AGENDA_KEY = 'agenda_form_data';
    const DASHBOARD_URL = '{$dashboardUrl}';
    
    // FIXED: Mapping nama ruang yang benar
    const ROOM_NAMES = {$roomNamesJson};
    
    let popupWindow = null;
    let checkInterval = null;
    
    // ========================================
    // TOMBOL "Gunakan Ruang Rapat" - BUKA TAB BARU
    // ========================================
    $(document).on('click', '#btn-gunakan-ruang-rapat', function(e) {
        e.preventDefault();
        
        // Validasi
        const namaRapat = $('#nama-rapat-input').val().trim();
        const tglKegiatan = $('#tgl-kegiatan-input').val().trim();
        
        if (!namaRapat) {
            swal('Peringatan', 'Harap isi Nama Rapat terlebih dahulu', 'warning');
            $('#nama-rapat-input').focus();
            return;
        }
        
        if (!tglKegiatan) {
            swal('Peringatan', 'Harap isi Tanggal Kegiatan terlebih dahulu', 'warning');
            $('#tgl-kegiatan-input').focus();
            return;
        }
        
        // Simpan data agenda ke localStorage
        const agendaData = {
            nama_rapat: namaRapat,
            tgl_kegiatan: tglKegiatan,
            tempat: $('#tempat-kegiatan').val(),
            timestamp: Date.now()
        };
        localStorage.setItem(AGENDA_KEY, JSON.stringify(agendaData));
        
        // Hapus data ruang lama jika ada
        localStorage.removeItem(STORAGE_KEY);
        
        // Buka tab baru
        const finalUrl = DASHBOARD_URL + '&t=' + Date.now();
        console.log('Opening URL:', finalUrl);
        
        popupWindow = window.open(finalUrl, '_blank');
        
        // Tampilkan waiting overlay
        $('#waiting-overlay').css('display', 'flex');
        
        // Mulai cek localStorage
        startListening();
    });
    
    // ========================================
    // LISTEN FOR DATA FROM TAB BARU
    // ========================================
    function startListening() {
        $(window).on('storage.ruangRapat', function(e) {
            if (e.originalEvent.key === STORAGE_KEY) {
                const data = e.originalEvent.newValue;
                if (data) {
                    handleRuangSelected(JSON.parse(data));
                }
            }
        });
        
        // Backup: Poll localStorage setiap 500ms
        checkInterval = setInterval(function() {
            const data = localStorage.getItem(STORAGE_KEY);
            if (data) {
                handleRuangSelected(JSON.parse(data));
            }
            
            if (popupWindow && popupWindow.closed) {
                stopListening();
                $('#waiting-overlay').hide();
            }
        }, 500);
    }
    
    function stopListening() {
        $(window).off('storage.ruangRapat');
        if (checkInterval) {
            clearInterval(checkInterval);
            checkInterval = null;
        }
    }
    
    // ========================================
    // HANDLE RUANG SELECTED - FIXED
    // ========================================
    function handleRuangSelected(data) {
        console.log('Ruang selected:', data);
        
        stopListening();
        $('#waiting-overlay').hide();
        
        // Update hidden fields
        $('#id-tempat-ruang').val(data.id_tempat);
        $('#waktu-mulai-ruang').val(data.waktu_mulai);
        $('#waktu-selesai-ruang').val(data.waktu_selesai);
        
        // FIXED: Gunakan nama ruang yang benar dari ROOM_NAMES
        // Bukan dari data.nama_tempat yang mungkin berisi nama kegiatan
        const namaRuang = ROOM_NAMES[data.id_tempat] || ('Ruang Rapat ' + data.id_tempat);
        
        // Update display info ruang
        $('#nama-ruang-terpilih').text(namaRuang);
        $('#waktu-ruang-terpilih').text(data.waktu_mulai_display + ' - ' + data.waktu_selesai_display);
        
        // FIXED: Update field tempat dengan NAMA RUANG, bukan nama kegiatan
        $('#tempat-kegiatan').val(namaRuang);
        
        // Show info box
        $('#ruang-info').addClass('show');
        
        // Hapus data dari localStorage
        localStorage.removeItem(STORAGE_KEY);
        localStorage.removeItem(AGENDA_KEY);
        
        // Tutup popup
        if (popupWindow && !popupWindow.closed) {
            popupWindow.close();
        }
        
        // Sukses
        swal('Berhasil!', 'Ruang rapat berhasil dipilih: ' + namaRuang, 'success');
    }
    
    // ========================================
    // CANCEL WAITING
    // ========================================
    $(document).on('click', '#btn-cancel-waiting', function() {
        stopListening();
        $('#waiting-overlay').hide();
        localStorage.removeItem(AGENDA_KEY);
        
        if (popupWindow && !popupWindow.closed) {
            popupWindow.close();
        }
    });
    
    // ========================================
    // BATALKAN RUANG RAPAT
    // ========================================
    $(document).on('click', '#btn-batal-ruang', function() {
        $('#ruang-info').removeClass('show');
        $('#id-tempat-ruang, #waktu-mulai-ruang, #waktu-selesai-ruang').val('');
        // Kosongkan juga field tempat
        $('#tempat-kegiatan').val('');
        console.log('Ruang rapat dibatalkan');
    });
    
    // ========================================
    // CEK DATA SAAT PAGE LOAD
    // ========================================
    $(document).ready(function() {
        const existingData = localStorage.getItem(STORAGE_KEY);
        if (existingData) {
            try {
                const data = JSON.parse(existingData);
                if (data.timestamp && (Date.now() - data.timestamp) < 300000) {
                    handleRuangSelected(data);
                } else {
                    localStorage.removeItem(STORAGE_KEY);
                }
            } catch (e) {
                localStorage.removeItem(STORAGE_KEY);
            }
        }
    });
    
})();
JS;

$this->registerJs($js, \yii\web\View::POS_END);
?>