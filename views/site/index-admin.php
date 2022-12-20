<?php

use app\models\JadwalRapatTempat;
use kartik\widgets\DateTimePicker;
use kartik\widgets\Select2;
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
</style>

<div class="container-fluid">
  <p>
    <?= Html::a('<i class="fa fa-pencil-alt"></i>Jadwalkan Ruang Rapat', Url::toRoute(['jadwal-rapat/create']), [
      'class' => 'btn btn-primary',
      'title' => "Jadwalkan Ruang Rapat",
      'role' => 'modal-remote',
      'data-toggle' => 'tooltip'
    ]) ?>
  </p>

  <body>
    <div class="card">
      <div class="card-header" style="background-color: #000000;">
        <h3 class=" card-title text-white"><b>Ruang Rapat 1 </b></h3>
        <div class="card-tools">
          <!-- Collapse Button -->
          <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
        <!-- /.card-tools -->
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div id='calendar'>

        </div>
      </div>
      <!-- /.card-body -->
    </div>

    <div class="card">
      <div class="card-header" style="background-color: #000000;">
        <h3 class=" card-title text-white"><b>Ruang Rapat 2 </b></h3>
        <div class="card-tools">
          <!-- Collapse Button -->
          <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
        <!-- /.card-tools -->
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div id='calendar2'>

        </div>
      </div>
      <!-- /.card-body -->
    </div>

    <div class="card">
      <div class="card-header" style="background-color: #000000;">
        <h3 class=" card-title text-white"><b>Ruang Rapat 3 </b></h3>
        <div class="card-tools">
          <!-- Collapse Button -->
          <button type="button " class="btn btn-tool btn-light" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
        <!-- /.card-tools -->
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div id='calendar3'>

        </div>
      </div>
      <!-- /.card-body -->
    </div>
  </body>
</div>

<?php

Modal::begin([
  'id' => "ajaxCrudModal",
  'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) . Html::button("Simpan", ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"]),
  'size' => "modal-lg",
]);
Modal::end();
?>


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

  <?= $form->field($modelrapat, 'nama_rapat')->textInput(['maxlength' => true]) ?>

  <div class='row'>
    <div class="col-md-9 col-12">
      <?= $form->field($tempat_rapat, 'nama_tempat')->widget(Select2::classname(), [
        'name' => 'nama_tempat',
        'data' => ArrayHelper::map(
          JadwalRapatTempat::find()->all(),
          'nama_tempat',
          'nama_tempat'
        ),
        'options' => ['placeholder' => 'Pilih Ruangan Rapat', 'id' => 'nama_tempat'],

      ])
      ?>
    </div>

    <div class="col-md-3 col-12">
      <?= $form->field($modelrapat, 'jumlah_peserta')->textInput() ?>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <?= $form->field($modelrapat, 'waktu_mulai')->widget(DateTimePicker::classname(), [
        'options' => ['placeholder' => 'Waktu Mulai', 'id' => 'waktu_mulai'],
        'disabled' => true,
        'pluginOptions' => [
          'format' => 'd-m-yyyy hh:ii',
          'autoclose' => true,

        ]
      ])->label('Waktu Mulai') ?>

    </div>
    <div class="col-md-6">
      <?= $form->field($modelrapat, 'waktu_selesai')->widget(DateTimePicker::classname(), [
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
    ],
    'options' => [
      'placeholder' => 'Pilih Catatan...',
      'id' => 'catatans'

    ],
  ]) ?>

  <?= $form->field($modelrapat, 'catatan')->textarea(['placeholder' => 'Catatan Yang Dipilih', 'rows' => 3, 'id' => 'form_catat'])->label('Hasil Pilihan'); ?>

  <?= Html::submitButton($modelrapat->isNewRecord ? 'Simpan' : 'Ubah', ['class' => 'btn btn-success']) ?>

  <?php ActiveForm::end(); ?>
  <?php Pjax::end() ?>


</div>
<?php
Modal::end();

?>


<?php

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
    selectable : true,
    initialView: 'timeGridWeek',
    themeSystem: 'bootstrap',
    nowIndicator:true,
    expandRows:false,
    selectMirror:true,
    headerToolbar: {
      left: 'prev,next today',

      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    dayHeaderFormat: { weekday: 'long', month: 'numeric', day: 'numeric', omitCommas: true },
    events: hasil,
    eventColor: '#378006',
    select: function(info) {
      let ruangan = "Ruang Rapat 1"
      $('#rapat').modal('show')
      $('#waktu_mulai').val(moment(info.start).format('DD-MM-YYYY H:mm'))
      $('#waktu_selesai').val(moment(info.end).format('DD-MM-YYYY H:mm'))
      $('#nama_tempat').val(ruangan)

    }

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
    nowIndicator:true,
    dayHeaderFormat: { weekday: 'long', month: 'numeric', day: 'numeric', omitCommas: true },
    headerToolbar: {
      left: 'prev,next today',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    selectMirror:true,
    events: hasil2,
    eventColor: '#378006'
  });

  calendar.render();
});

document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar3');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    selectable : true,
    locale: 'id',
    initialView: 'timeGridWeek',
    nowIndicator:true,
    selectOverlap:false,
    selectMirror:true,
    dayHeaderFormat: { weekday: 'long', month: 'numeric', day: 'numeric', omitCommas: true },
    headerToolbar: {
      left: 'prev,next today',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    events: hasil3,
    eventColor: '#378006'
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
?>