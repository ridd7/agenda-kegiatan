<?php

use app\models\JadwalRapatFile;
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
<div class="jadwal-rapat-form">
    <?php Pjax::begin(['id' => 'hidden']) ?>
    <?php $form = ActiveForm::begin(['id' => 'form_agenda']); ?>

    <?= $form->field($model, 'nama_rapat')->textInput(['maxlength' => true]) ?>

    <div class='row'>
        <div class="col-md-9 col-12">
            <?= $form->field($tempat_rapat, 'nama_tempat')->widget(Select2::classname(), [
                'name' => 'nama_tempat',
                'data' => ArrayHelper::map(
                    JadwalRapatTempat::find()->all(),
                    'nama_tempat',
                    function ($model) {
                        return $model['nama_tempat'];
                    }
                ),
                'options' => ['placeholder' => 'Pilih Ruangan Rapat', 'id' => 'tempat'],

            ])
            ?>
        </div>

        <div class="col-md-3 col-12">
            <?= $form->field($model, 'jumlah_peserta')->textInput() ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'waktu_mulai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Waktu Mulai', 'id' => 'waktu_mulai'],
                'pluginOptions' => [
                    'format' => 'd-m-yyyy hh:ii',
                    'autoclose' => true,

                ]
            ])->label('Waktu Mulai') ?>

        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'waktu_selesai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Waktu Selesai ', 'id' => 'waktu_selesai'],
                'pluginOptions' => [
                    'format' => 'd-m-yyyy hh:ii',
                    'autoclose' => true,
                ]
            ])->label('Waktu Selesai') ?>
        </div>
    </div>

    <div class="row" id='alert'>

    
    </div>

    <?php echo '<label class="control-label">Catatan</label>'; ?>

    <?= Select2::widget([
        'name' => 'state_10',
        'data' => [
            'Membutuhkan Infocus' => 'Membutuhkan Infocus',
            'Membutuhkan Operator' => 'Membutuhkan Operator',
            'Membutuhkan WebCam' => 'Membutuhkan WebCam',
            'Membutuhkan Fotografer' => 'Membutuhkan Fotografer',
            "DLL" => "DLL"
        ],
        'options' => [
            'placeholder' => 'Pilih Catatan...',
            'id' => 'catatans'

        ],
    ]) ?>

    <?= $form->field($model, 'catatan')->textarea(['placeholder' => 'Catatan Yang Dipilih', 'rows' => 3, 'id' => 'form_catat', "disabled" => true])->label('Hasil Pilihan'); ?>

    <?php ActiveForm::end(); ?>
    <?php Pjax::end() ?>


</div>

<?php
$field_al = '<div class="col-md-6" id = "form_alert"><p class="badge badge-pill badge-danger"><i class="fas fa-exclamation-triangle"></i>Jam Penggunaan Ruang Rapat Sudah Dipesan</p></div>';
$field_alert = '<div class="col-md-6" id = "form_alerts"><p class="badge badge-pill badge-danger"><i class="fas fa-exclamation-triangle"></i>Jam Penggunaan Ruang Rapat Sudah Dipesan</p></div>';
$waktu = Url::toRoute(['jadwal-rapat/check-time']);
$crf = Yii::$app->request->getCsrfToken();

$script = <<< JS
    var form = 0;
    $('#tambah_form').click((event) => {
        event.preventDefault();
        
        addMakanan();

    })

    function checkSelect(){
        var f = '{$field_al}' + '{$field_alert}';
        if($('#waktu_mulai').val()!= '' && $('#waktu_selesai').val()!= '' && $('#tempat').val()!= '') {
            let data =  new FormData()
            data.append('waktu_mulai', $('#waktu_mulai').val())
            data.append('waktu_selesai', $('#waktu_selesai').val())
            data.append('tempat', $('#tempat').val())
            data.append('_csrf-X2NzcmYtbWFuYWplbWVu', "${crf}")
            fetch(
                "{$waktu}",{
                    method:"POST",
                    body : data
                })
                .then((response) => response.json())
                .then((result) => {
                    console.log(result)
                    if(result.status == true){
                        $('#tambah-form').prop('disabled',true)
                        $('#form_alert').remove();
                        $('#form_alerts').remove();
                        $('#alert').append(f);
                    }else if(result.status == false){
                        $('#tambah-form').prop('disabled',false)
                        $('#form_alert').remove();
                        $('#form_alerts').remove();

                    }

                })
        }
    }
    

    $('#tempat').change(function(){
        checkSelect()
    })

    $('#waktu_mulai').change(function(){
        checkSelect()
    })

    $('#waktu_selesai').change(function(){
        checkSelect()
    })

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

 JS;
$this->registerJs($script, View::POS_END);

?>