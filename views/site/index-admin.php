<?php

use app\models\JadwalRapat;
use app\models\JadwalRapatTempat;
use app\models\User;
use kartik\grid\GridView;
use kartik\widgets\DateTimePicker;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;


$this->title = 'Beranda'; ?>
<style>
  .fc-right .fc-prev-button, .fc-right .fc-next-button{
    background-color: #b1d583;
    background-image: none;
}

</style>

<div class="container-fluid">
<body>
    <div id='calendar'>


    </div>

    <div id='calendar2'>


    </div>

    <div id='calendar3'>


    </div>
  </body>

    
</div>

<?php

$script = <<< JS


    var hasil = {$hasil}
    console.log(hasil)
    
    document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    selectable : true,
    initialView: 'timeGridWeek',
    themeSystem: 'bootstrap',
    nowIndicator:true,
    slotMinTime: "07:00",
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    events: hasil,
    dateClick: function(info) {
      console.log('clicked ' + info.dateStr);
    },
    select: function(info) {
      console.log('selected ' + info.start + ' to ' + info.end);
    },
    eventColor: '#378006'
  });

  calendar.render();
});

document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar2');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    selectable : true,
    initialView: 'timeGridWeek',
    nowIndicator:true,

    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    events: hasil,
    eventColor: '#378006'
  });

  calendar.render();
});

document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar3');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    selectable : true,
    initialView: 'timeGridWeek',
    nowIndicator:true,

    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    events: hasil,
    eventColor: '#378006'
  });

  calendar.render();
});
JS;
$this->registerJs($script,View::POS_END);
$this->registerJsFile("@web/js/fullcalendar/index.global.js",[
    'depends' => [
        \yii\web\JqueryAsset::className()
    ]
]);
?>
