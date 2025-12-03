<?php
/**
 * FILE: views/site/index-admin.php
 * UPDATED: Auto-navigate ke tanggal kegiatan + simplified legend
 */

use app\models\JadwalRapatTempat;
use kartik\widgets\DateTimePicker;
use kartik\select2\Select2;
use yii\bootstrap4\Modal;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\View;
use yii\widgets\Pjax;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii2ajaxcrud\ajaxcrud\CrudAsset;

CrudAsset::register($this);

$this->title = 'Beranda';

// Cek apakah ini mode pilih ruang dari agenda
$pilihRuang = Yii::$app->request->get('pilih_ruang');
$fromAgenda = Yii::$app->request->get('from') === 'agenda';
$isSelectMode = $pilihRuang && $fromAgenda;
?>

<style>
  #calendar .fc-scrollgrid-section-header,
  #calendar2 .fc-scrollgrid-section-header,
  #calendar3 .fc-scrollgrid-section-header {
    background-color: #285430;
  }
  
  #calendar .fc-col-header-cell,
  #calendar2 .fc-col-header-cell,
  #calendar3 .fc-col-header-cell {
    height: 50px;
  }

  #calendar .fc-col-header-cell-cushion,
  #calendar2 .fc-col-header-cell-cushion,
  #calendar3 .fc-col-header-cell-cushion {
    color: white;
  }

  #calendar .fc-daygrid-event,
  #calendar2 .fc-daygrid-event,
  #calendar3 .fc-daygrid-event {
    color: white;
    background-color: #285430;
  }

  #calendar .fc-timegrid-axis,
  #calendar2 .fc-timegrid-axis,
  #calendar3 .fc-timegrid-axis {
    background-color: #285430;
  }

  #calendar .fc-button,
  #calendar2 .fc-button,
  #calendar3 .fc-button {
    background-color: #285430;
  }

  #calendar .fc-scrollgrid-shrink-cushion,
  #calendar2 .fc-scrollgrid-shrink-cushion,
  #calendar3 .fc-scrollgrid-shrink-cushion {
    color: white;
  }

  /* Legend styles - simplified */
  .legend-container {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 15px;
    padding: 10px 15px;
    background: #f8f9fa;
    border-radius: 8px;
  }
  
  .legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
  }
  
  .legend-dot {
    width: 20px;
    height: 20px;
    border-radius: 4px;
    display: inline-block;
  }
  
  .legend-dot.terisi {
    background-color: #dc3545;
  }
  
  .legend-dot.kosong {
    background-color: #28a745;
    border: 2px dashed #28a745;
    background: repeating-linear-gradient(
      45deg,
      #e8f5e9,
      #e8f5e9 5px,
      #c8e6c9 5px,
      #c8e6c9 10px
    );
  }
  
  /* Style untuk mode pilih ruang */
  .select-mode-banner {
    background: linear-gradient(135deg, #10A19D 0%, #285430 100%);
    color: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  }
  
  .select-mode-banner h4 {
    margin: 0 0 10px 0;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  
  .select-mode-banner .agenda-info {
    background: rgba(255,255,255,0.2);
    padding: 10px 15px;
    border-radius: 8px;
    margin-top: 10px;
  }
  
  .select-mode-banner .btn-cancel {
    margin-top: 15px;
  }
  
  .highlight-card {
    animation: pulseGlow 2s infinite;
  }
  
  @keyframes pulseGlow {
    0%, 100% { box-shadow: 0 0 5px rgba(16, 161, 157, 0.5); }
    50% { box-shadow: 0 0 20px rgba(16, 161, 157, 0.8); }
  }
  
  /* Highlight untuk slot yang dipilih */
  .fc-highlight {
    background: rgba(40, 167, 69, 0.3) !important;
  }
  
  /* Event/jadwal yang sudah ada - warna merah */
  .fc-event {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
  }
</style>

<?php Pjax::begin() ?>
<div class="container-fluid">

  <?php if ($isSelectMode): ?>
  <!-- BANNER MODE PILIH RUANG -->
  <div class="select-mode-banner" id="select-mode-banner">
    <h4>
      <i class="fas fa-hand-pointer"></i>
      Mode Pilih Ruang Rapat
    </h4>
    <p style="margin:0;">Klik pada slot waktu <strong>kosong (hijau)</strong> di salah satu kalender untuk memilih ruang dan waktu rapat.</p>
    
    <div class="agenda-info" id="agenda-info-display">
      <strong><i class="fas fa-calendar-alt"></i> Agenda:</strong> <span id="display-nama-rapat">Loading...</span><br>
      <small><i class="far fa-clock"></i> Tanggal Kegiatan: <span id="display-tgl-kegiatan">-</span></small>
    </div>
    
    <button type="button" class="btn btn-outline-light btn-cancel" id="btn-cancel-select">
      <i class="fas fa-times"></i> Batalkan & Tutup
    </button>
  </div>
  <?php endif; ?>

  <body>
    <!-- Ruang Rapat 1 -->
    <div class="card <?= $isSelectMode ? 'highlight-card' : '' ?>">
      <div class="card-header" style="background-color: #10A19D;">
        <h3 class="card-title text-white"><b>Ruang Rapat 1 - Ruang Rapat Terbesar</b></h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
      </div>
      <div class="card-body">
        <!-- Simplified Legend -->
        <div class="legend-container">
          <div class="legend-item">
            <span class="legend-dot terisi"></span>
            <span>Sudah Terisi</span>
          </div>
          <div class="legend-item">
            <span class="legend-dot kosong"></span>
            <span>Kosong (Klik untuk pilih)</span>
          </div>
        </div>
        <div id='calendar'></div>
      </div>
    </div>

    <!-- Ruang Rapat 2 -->
    <div class="card <?= $isSelectMode ? 'highlight-card' : '' ?>">
      <div class="card-header" style="background-color: #10A19D;">
        <h3 class="card-title text-white"><b>Ruang Rapat 2 - Dibelakang Sub Bagian Umum</b></h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
      </div>
      <div class="card-body">
        <div class="legend-container">
          <div class="legend-item">
            <span class="legend-dot terisi"></span>
            <span>Sudah Terisi</span>
          </div>
          <div class="legend-item">
            <span class="legend-dot kosong"></span>
            <span>Kosong (Klik untuk pilih)</span>
          </div>
        </div>
        <div id='calendar2'></div>
      </div>
    </div>

    <!-- Ruang Rapat 3 -->
    <div class="card <?= $isSelectMode ? 'highlight-card' : '' ?>">
      <div class="card-header" style="background-color: #10A19D;">
        <h3 class="card-title text-white"><b>Ruang Rapat 3 - Didekat Ruang Kepala Bappeda</b></h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
      </div>
      <div class="card-body">
        <div class="legend-container">
          <div class="legend-item">
            <span class="legend-dot terisi"></span>
            <span>Sudah Terisi</span>
          </div>
          <div class="legend-item">
            <span class="legend-dot kosong"></span>
            <span>Kosong (Klik untuk pilih)</span>
          </div>
        </div>
        <div id='calendar3'></div>
      </div>
    </div>
  </body>
</div>
<?php Pjax::end() ?>

<?php
// Modal untuk mode NORMAL (bukan dari agenda)
Modal::begin([
  'title' => 'Jadwalkan Ruang Rapat',
  'id' => 'rapat',
  'size' => "modal-lg",
]);
?>
<div class="jadwal-rapat-form">
  <?php Pjax::begin(['id' => 'hidden']) ?>
  <?php $form = ActiveForm::begin(); ?>

  <?= $form->field($model, 'nama_rapat')->textInput(['maxlength' => true,'id' => 'nama_rapat']) ?>

  <div class='row'>
    <div class="col-md-9 col-12">
      <?= $form->field($model, 'id_tempat')->widget(Select2::classname(), [
        'name' => 'nama_tempat',
        'value' => $tempat_rapat->nama_tempat,
        'maintainOrder' => true,
        'data' => ArrayHelper::map(
          JadwalRapatTempat::find()->all(),
          'id',
          'nama_tempat'
        ),
        'options' => ['placeholder' => 'Pilih Ruangan Rapat', "id" => "nama_tempat", 'disabled' => true,],
      ])->label('Nama Ruangan Rapat')
      ?>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <?= $form->field($model, 'waktu_mulai')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Waktu Mulai', 'id' => 'waktu_mulai'],
        'disabled' => true,
        'pluginOptions' => [
          'format' => 'd-m-yyyy hh:ii',
          'autoclose' => true,
        ]
      ])->label('Waktu Mulai') ?>
    </div>
    <div class="col-md-6">
      <?= $form->field($model, 'waktu_selesai')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Waktu Selesai ', 'id' => 'waktu_selesai'],
        'disabled' => true,
        'pluginOptions' => [
          'format' => 'd-m-yyyy hh:ii',
          'autoclose' => true,
        ]
      ])->label('Waktu Selesai') ?>
    </div>
  </div>

  <div class="form-group">
    <?= Html::submitButton($model->isNewRecord ? 'Simpan' : 'Ubah', ['class' => 'btn btn-primary','id'=> 'submit',]) ?>
  </div>

  <?php ActiveForm::end(); ?>
  <?php Pjax::end() ?>
</div>
<?php Modal::end(); ?>


<?php
$crf = Yii::$app->request->getCsrfToken();
$jadwal_rapat = Url::toRoute(['site/insert-rapat']);
$reload = Url::toRoute(['site/index']);

// Convert PHP variable ke JS
$isSelectModeJs = $isSelectMode ? 'true' : 'false';

$script = <<< JS
var hasil = {$hasil}
var hasil2 = {$hasil2}
var hasil3 = {$hasil3}
var IS_SELECT_MODE = {$isSelectModeJs};

console.log('Dashboard loaded. IS_SELECT_MODE:', IS_SELECT_MODE);

// Nama ruang untuk referensi - FIXED: Nama singkat saja
var ROOM_NAMES = {
    1: 'Ruang Rapat 1',
    2: 'Ruang Rapat 2', 
    3: 'Ruang Rapat 3'
};

// Variable untuk menyimpan tanggal target
var targetDate = null;
var targetHour = 8; // Default jam 8 pagi

// ========================================
// MODE PILIH RUANG: Load agenda info & parse tanggal
// ========================================
if (IS_SELECT_MODE) {
    $(document).ready(function() {
        var agendaData = localStorage.getItem('agenda_form_data');
        if (agendaData) {
            var data = JSON.parse(agendaData);
            $('#display-nama-rapat').text(data.nama_rapat || '-');
            $('#display-tgl-kegiatan').text(data.tgl_kegiatan || '-');
            
            // Parse tanggal untuk navigate calendar
            // Format: DD-MM-YYYY HH:mm
            if (data.tgl_kegiatan) {
                var parts = data.tgl_kegiatan.split(' ');
                var dateParts = parts[0].split('-'); // DD-MM-YYYY
                var timeParts = parts[1] ? parts[1].split(':') : ['08', '00']; // HH:mm
                
                // Buat Date object
                targetDate = new Date(
                    parseInt(dateParts[2]),     // Year
                    parseInt(dateParts[1]) - 1, // Month (0-indexed)
                    parseInt(dateParts[0]),     // Day
                    parseInt(timeParts[0]),     // Hour
                    parseInt(timeParts[1])      // Minute
                );
                targetHour = parseInt(timeParts[0]);
                
                console.log('Target date parsed:', targetDate);
                console.log('Target hour:', targetHour);
            }
        } else {
            $('#display-nama-rapat').text('Data tidak ditemukan');
        }
    });
    
    // Cancel button
    $('#btn-cancel-select').click(function() {
        localStorage.removeItem('agenda_form_data');
        window.close();
    });
}

// ========================================
// FUNGSI UNTUK NAVIGATE CALENDAR KE TANGGAL & JAM
// ========================================
function navigateCalendarToTarget(calendar) {
    if (targetDate && IS_SELECT_MODE) {
        // Navigate ke tanggal
        calendar.gotoDate(targetDate);
        
        // Scroll ke jam yang sesuai
        setTimeout(function() {
            // Cari elemen time slot yang sesuai dengan jam target
            var timeSlot = document.querySelector('.fc-timegrid-slot[data-time="' + 
                String(targetHour).padStart(2, '0') + ':00:00"]');
            if (timeSlot) {
                timeSlot.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, 300);
    }
}

// ========================================
// FUNGSI UNTUK HANDLE SELECT SLOT
// ========================================
function handleSlotSelect(info, roomId) {
    if (IS_SELECT_MODE) {
        // MODE PILIH RUANG UNTUK AGENDA
        var ruangData = {
            id_tempat: roomId,
            nama_tempat: ROOM_NAMES[roomId],
            waktu_mulai: moment(info.start).format('YYYY-MM-DD HH:mm:ss'),
            waktu_selesai: moment(info.end).format('YYYY-MM-DD HH:mm:ss'),
            waktu_mulai_display: moment(info.start).format('DD-MM-YYYY HH:mm'),
            waktu_selesai_display: moment(info.end).format('DD-MM-YYYY HH:mm'),
            timestamp: Date.now()
        };
        
        console.log('Selected for agenda:', ruangData);
        
        // Konfirmasi
        swal({
            title: 'Konfirmasi Pilihan',
            text: 'Ruang: ' + ruangData.nama_tempat + '\\n' +
                  'Waktu: ' + ruangData.waktu_mulai_display + ' s/d ' + ruangData.waktu_selesai_display,
            icon: 'info',
            buttons: {
                cancel: 'Batal',
                confirm: {
                    text: 'Ya, Pilih Ini',
                    value: true,
                    className: 'btn-success'
                }
            }
        }).then(function(result) {
            if (result) {
                // Simpan ke localStorage
                localStorage.setItem('ruang_rapat_selected', JSON.stringify(ruangData));
                
                // Hapus data agenda temp
                localStorage.removeItem('agenda_form_data');
                
                swal({
                    title: 'Berhasil!',
                    text: 'Ruang rapat dipilih. Tab ini akan ditutup...',
                    icon: 'success',
                    timer: 1500,
                    buttons: false
                });
                
                // Tutup tab setelah 1.5 detik
                setTimeout(function() {
                    window.close();
                }, 1500);
            }
        });
        
    } else {
        // MODE NORMAL - Buka modal jadwal rapat
        $('#rapat').modal('show');
        $('#nama_rapat').val('').prop('readonly', false);
        $('#waktu_mulai').val(moment(info.start).format('DD-MM-YYYY H:mm'));
        $('#waktu_selesai').val(moment(info.end).format('DD-MM-YYYY H:mm'));
        $('#nama_tempat').val(roomId).trigger('change');
        $('#submit').text('Simpan').removeClass('btn-success').addClass('btn-primary');
    }
}

// ========================================
// CALENDAR 1
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    window.calendar1 = new FullCalendar.Calendar(calendarEl, {
        locale: 'id',
        selectOverlap: false,
        slotDuration: '00:30:00',
        snapDuration: '00:10:00',
        slotMinTime: '08:00:00',
        slotMaxTime: '22:00:00',
        selectable: true,
        height: 700,
        initialView: 'timeGridDay', // Langsung view harian agar lebih fokus
        themeSystem: 'bootstrap',
        nowIndicator: true,
        selectMirror: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridDay,timeGridWeek'
        },
        dayHeaderFormat: { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' },
        events: hasil,
        eventColor: '#dc3545', // Merah untuk slot terisi
        select: function(info) {
            handleSlotSelect(info, 1);
        },
    });

    window.calendar1.render();
    
    // Auto-navigate ke tanggal target setelah render
    setTimeout(function() {
        navigateCalendarToTarget(window.calendar1);
    }, 100);
});

// ========================================
// CALENDAR 2
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar2');

    window.calendar2 = new FullCalendar.Calendar(calendarEl, {
        selectable: true,
        locale: 'id',
        selectOverlap: false,
        initialView: 'timeGridDay',
        slotMinTime: '08:00:00',
        slotMaxTime: '22:00:00',
        height: 700,
        slotDuration: '00:30:00',
        snapDuration: '00:10:00',
        nowIndicator: true,
        dayHeaderFormat: { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' },
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridDay,timeGridWeek'
        },
        selectMirror: true,
        events: hasil2,
        eventColor: '#dc3545',
        select: function(info) {
            handleSlotSelect(info, 2);
        },
    });

    window.calendar2.render();
    
    setTimeout(function() {
        navigateCalendarToTarget(window.calendar2);
    }, 100);
});

// ========================================
// CALENDAR 3
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar3');

    window.calendar3 = new FullCalendar.Calendar(calendarEl, {
        selectable: true,
        locale: 'id',
        initialView: 'timeGridDay',
        nowIndicator: true,
        selectOverlap: false,
        height: 700,
        slotMinTime: '08:00:00',
        slotMaxTime: '22:00:00',
        slotDuration: '00:30:00',
        snapDuration: '00:10:00',
        selectMirror: true,
        dayHeaderFormat: { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' },
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridDay,timeGridWeek'
        },
        events: hasil3,
        eventColor: '#dc3545',
        select: function(info) {
            handleSlotSelect(info, 3);
        },
    });

    window.calendar3.render();
    
    setTimeout(function() {
        navigateCalendarToTarget(window.calendar3);
    }, 100);
});

// ========================================
// SUBMIT UNTUK MODE NORMAL
// ========================================
$('#submit').click((event) => {
    event.preventDefault();
    
    // Hanya untuk mode normal, bukan select mode
    if (IS_SELECT_MODE) return;
    
    $('#submit').attr("disabled", true);

    let data = new FormData();
    data.append('nama_rapat', $('#nama_rapat').val());
    data.append('waktu_mulai', $('#waktu_mulai').val());
    data.append('waktu_selesai', $('#waktu_selesai').val());
    data.append('nama_tempat', $('#nama_tempat').val());
    data.append('_csrf-X2NzcmYtbWFuYWplbWVu', yii.getCsrfToken());

    fetch("/index.php?r=site/insert-rapat", {
        method: "POST",
        body: data
    })
    .then((response) => response.json())
    .then((result) => {
        if (result.status == true) {
            swal("Berhasil", "Ruang Rapat Berhasil Dijadwalkan", "success")
            .then(() => {
                $('#submit').attr("disabled", false);
                $('#rapat').modal('hide');
                location.reload();
            });
        } else {
            swal("Gagal", result.pesan || "Ruang Rapat Gagal Dijadwalkan", "error");
            $('#submit').attr("disabled", false);
        }
    })
    .catch((error) => {
        console.error('Error:', error);
        swal("Error", "Terjadi kesalahan: " + error, "error");
        $('#submit').attr("disabled", false);
    });
});

$('#jadwalkan').click((event) => {
    event.preventDefault();
    $('#rapat').modal('show')
});
JS;

$this->registerJs($script, View::POS_END);
$this->registerJsFile("@web/js/fullcalendar/index.global.js", [
  'depends' => [
    \yii\web\JqueryAsset::className()
  ]
]);
$this->registerJsFile("@web/js/fullcalendar/packages/core/locales/id.global.js", [
  'depends' => [
    \yii\web\JqueryAsset::className()
  ]
]);
$this->registerJsFile("@web/js/moment.js", [
  'depends' => [
    \yii\web\JqueryAsset::className()
  ]
]);
$this->registerJsFile("@web/js/sweetalert.min.js", [
  'depends' => [
    \yii\web\JqueryAsset::className()
  ]
]);
?>