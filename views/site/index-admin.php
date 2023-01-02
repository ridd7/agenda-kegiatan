<?php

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

$this->title = 'Beranda'; ?>
<style>
  #calendar .fc-scrollgrid-section-header {
    background-color: #285430;
  }
  

  #calendar .fc-col-header-cell {
    height: 50px;
  }


  #calendar .fc-col-header-cell-cushion {
    color: white;
  }

  #calendar .fc-daygrid-event {
    color: white;
  }

  #calendar .fc-daygrid-event {
    background-color: #285430;
  }


  #calendar .fc-timegrid-axis {
    background-color: #285430;
  }

  #calendar .fc-button {
    background-color: #285430;
  }

  #calendar .fc-scrollgrid-shrink-cushion {
    color: white;
  }

  #calendar2 .fc-scrollgrid-section-header {
    background-color: #285430;
  }

  #calendar2 .fc-button {
    background-color: #285430;
  }

  #calendar2 .fc-daygrid-event {
    color: white;
  }

  #calendar2 .fc-daygrid-event {
    background-color: #285430;
  }

  #calendar2 .fc-col-header-cell-cushion {
    color: white;
  }

  #calendar2 .fc-col-header-cell {
    height: 50px;
  }

  #calendar2 .fc-timegrid-axis {
    background-color: #285430;
  }

  #calendar2 .fc-scrollgrid-shrink-cushion {
    color: white;
  }

  #calendar3 .fc-scrollgrid-section-header {
    background-color: #285430;
  }

  #calendar3 .fc-button {
    background-color: #285430;
  }

  #calendar3 .fc-daygrid-event {
    color: white;
  }

  #calendar3 .fc-col-header-cell {
    height: 50px;
  }

  #calendar3 .fc-daygrid-event {
    background-color: #285430;
  }

  #calendar3 .fc-col-header-cell-cushion {
    color: white;
  }

  #calendar3 .fc-timegrid-axis {
    background-color: #285430;
  }

  #calendar3 .fc-scrollgrid-shrink-cushion {
    color: white;
  }

  .dot {
  height: 25px;
  width: 25px;
  background-color: #1D1CE5;
  border-radius: 50%;
  display: inline-block;
}
.dot2 {
  height: 25px;
  width: 25px;
  background-color: #CF0A0A;
  border-radius: 50%;
  display: inline-block;
  margin-left: 10px;
}
.dot3 {
  height: 25px;
  width: 25px;
  background-color: #367E18;
  border-radius: 50%;
  display: inline-block;
  margin-left: 10px;

}
.dot4 {
  height: 25px;
  width: 25px;
  background-color: #0F3460;
  border-radius: 50%;
  display: inline-block;
  margin-left: 10px;

}
.color{
  margin-left: 5px;
}
</style>
<?php Pjax::begin() ?>
<div class="container-fluid">
  <body>
    <div class="card">
      <div class="card-header" style="background-color: #10A19D;">
        <h3 class=" card-title text-white"><b>Ruang Rapat 1 </b></h3>
        <div class="card-tools">
          <!-- Collapse Button -->
          <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
        <!-- /.card-tools -->
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="row">
        <span class="dot"></span>
        <p class = "color"> Diproses</p>
        <span class="dot2"></span>
        <p class = "color"> Ditolak</p>
        <span class="dot3"></span>
        <p class = "color"> Diterima</p>
        <span class="dot4"></span>
        <p class = "color"> Selesai Dilaksanakan</p>
        </div>
        <div id='calendar'>

        </div>
      </div>
      <!-- /.card-body -->
    </div>

    <div class="card">
      <div class="card-header" style="background-color: #10A19D;">
        <h3 class=" card-title text-white"><b>Ruang Rapat 2 </b></h3>
        <div class="card-tools">
          <!-- Collapse Button -->
          <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
        <!-- /.card-tools -->
      </div>
      <!-- /.card-header -->
      <div class="card-body">
      <div class="row">
        <span class="dot"></span>
        <p class = "color"> Diproses</p>
        <span class="dot2"></span>
        <p class = "color"> Ditolak</p>
        <span class="dot3"></span>
        <p class = "color"> Diterima</p>
        <span class="dot4"></span>
        <p class = "color"> Selesai Dilaksanakan</p>
        </div>
        <div id='calendar2'>

        </div>
      </div>
      <!-- /.card-body -->
    </div>

    <div class="card">
      <div class="card-header" style="background-color: #10A19D;">
        <h3 class=" card-title text-white"><b>Ruang Rapat 3 </b></h3>
        <div class="card-tools">
          <!-- Collapse Button -->
          <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
        <!-- /.card-tools -->
      </div>
      <!-- /.card-header -->
      <div class="card-body">
      <div class="row">
        <span class="dot"></span>
        <p class = "color"> Diproses</p>
        <span class="dot2"></span>
        <p class = "color"> Ditolak</p>
        <span class="dot3"></span>
        <p class = "color"> Diterima</p>
        <span class="dot4"></span>
        <p class = "color"> Selesai Dilaksanakan</p>
        </div>
        <div id='calendar3'>

        </div>
      </div>
      <!-- /.card-body -->
    </div>
  </body>
</div>
<?php Pjax::end() ?>


<?php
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

    <div class="col-md-3 col-12">
      <?= $form->field($model, 'jumlah_peserta')->textInput(['id' => 'jumlah_peserta']) ?>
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

  <?php echo '<label class="control-label">Catatan</label>'; ?>

  <?= Select2::widget([
    'name' => 'state_10',
    'data' => [
      'Membutuhkan Infocus' => 'Membutuhkan Infocus',
      'Membutuhkan Operator' => 'Membutuhkan Operator',
      'Membutuhkan WebCam' => 'Membutuhkan WebCam',
      'Membutuhkan Fotografer' => 'Membutuhkan Fotografer',
      'DLL' => 'DLL'
    ],
    'options' => [
      'placeholder' => 'Pilih Catatan...',
      'id' => 'catatans'

    ],
  ]) ?>

  <?= $form->field($model, 'catatan')->textarea(['placeholder' => 'Catatan Yang Dipilih', 'rows' => 3, 'id' => 'form_catat', 'disabled' => true])->label('Hasil Pilihan'); ?>

  <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Simpan' : 'Ubah', ['class' => 'btn btn-primary','id'=> 'submit',]) ?>
    </div>

  <?php ActiveForm::end(); ?>
  <?php Pjax::end() ?>


</div>
<?php
Modal::end();

?>


<?php
$crf = Yii::$app->request->getCsrfToken();
$jadwal_rapat = Url::toRoute(['site/insert-rapat']);
$reload = Url::toRoute(['site/index']);
$script = <<< JS
    var hasil = {$hasil}
    var hasil2 = {$hasil2}
    var hasil3 = {$hasil3}
    console.log(hasil)
    
    document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    locale: 'id',
    selectOverlap:false,
    slotDuration: '00:30:00',
    snapDuration: '00:10:00',
    slotMinTime:'08:00:00',
    slotMaxTime:'22:00:00',
    selectable : true,
    height: 900,
    initialView: 'timeGridWeek',
    themeSystem: 'bootstrap',
    nowIndicator:true,
    selectMirror:true,
    
    headerToolbar: {
      left: 'prev,next today',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    dayHeaderFormat: { weekday: 'long', month: 'numeric', day: 'numeric', omitCommas: true },
    events: hasil,
    eventColor: '#378006',
    select: function(info) {
      $('#rapat').modal('show')
      $('#waktu_mulai').val(moment(info.start).format('DD-MM-YYYY H:mm'))
      $('#waktu_selesai').val(moment(info.end).format('DD-MM-YYYY H:mm'))
      $('#nama_tempat').val(1).trigger('change')

    },

  });

  calendar.render();
});

document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar2');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    selectable : true,
    locale: 'id',
    selectOverlap:false,
    initialView: 'timeGridWeek',
    slotMinTime:'08:00:00',
    slotMaxTime:'22:00:00',
    height: 900,
    slotDuration: '00:30:00',
    snapDuration: '00:10:00',
    nowIndicator:true,
    dayHeaderFormat: { weekday: 'long', month: 'numeric', day: 'numeric', omitCommas: true },
    headerToolbar: {
      left: 'prev,next today',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    selectMirror:true,
    events: hasil2,
    eventColor: '#378006',
    select: function(info) {
      $('#rapat').modal('show')
      $('#waktu_mulai').val(moment(info.start).format('DD-MM-YYYY H:mm'))
      $('#waktu_selesai').val(moment(info.end).format('DD-MM-YYYY H:mm'))
      $('#nama_tempat').val(2).trigger('change')

    },
  });

  calendar.render();
});

$('#catatans').change(function(){
        var value = $(this).val()
        console.log(value)
        if(value == "DLL"){
          $('#form_catat').attr("disabled", false)

        }
        if( $('#form_catat').html() != "" && value != "DLL"){
            $('#form_catat').append(', ' + value)
        }else if (value != "DLL"){
            $('#form_catat').append(value)

        }
    })

    $('#submit').click((event) => {
        event.preventDefault();
        if($('#jumlah_peserta').val() == ''){
        swal("Gagal", "Harap Mengisi Jumlah Peserta", "error")
      }else{
        submitButton()
      }

    })

    $('#jadwalkan').click((event) => {
        event.preventDefault();
        $('#rapat').modal('show')
    })

    function submitButton(){
      $('#submit').attr("disabled", false)
            let data =  new FormData()
            data.append('nama_rapat', $('#nama_rapat').val())
            data.append('waktu_mulai', $('#waktu_mulai').val())
            data.append('waktu_selesai', $('#waktu_selesai').val())
            data.append('jumlah_peserta', $('#jumlah_peserta').val())
            data.append('waktu_mulai', $('#waktu_mulai').val())
            data.append('nama_tempat', $('#nama_tempat').val())
            data.append('catatan', $('#form_catat').val())
            data.append('_csrf-X2NzcmYtbWFuYWplbWVu', "{$crf}")
            fetch(
                "{$jadwal_rapat}",{
                    method:"POST",
                    body : data
                })
                .then((response) => response.json())
                .then((result) => {
                    if(result.status == true){
                      swal("Berhasil", "Ruang Rapat Berhasil Dijadwalkan", "success")
                      .then((value) => {
                        $('#submit').attr("disabled", false)
                        $('#rapat').modal('hide')
                        location.reload();
                      });
                    }else if(result.status == false){
                      swal("Gagal", "Ruang Rapat Gagal Dijadwalkan", "error")
                    }

                })
    }

    

document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar3');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    selectable : true,
    locale: 'id',
    initialView: 'timeGridWeek',
    nowIndicator:true,
    selectOverlap:false,
    height: 900,
    slotMinTime:'08:00:00',
    slotMaxTime:'22:00:00',
    slotDuration: '00:30:00',
    snapDuration: '00:10:00',
    selectMirror:true,
    dayHeaderFormat: { weekday: 'long', month: 'numeric', day: 'numeric', omitCommas: true },
    headerToolbar: {
      left: 'prev,next today',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    events: hasil3,
    eventColor: '#378006',
    select: function(info) {
      $('#rapat').modal('show')
      $('#waktu_mulai').val(moment(info.start).format('DD-MM-YYYY H:mm'))
      $('#waktu_selesai').val(moment(info.end).format('DD-MM-YYYY H:mm'))
      $('#nama_tempat').val(3).trigger('change')

    },
  });

  calendar.render();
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