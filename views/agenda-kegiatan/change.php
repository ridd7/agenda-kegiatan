<?php

use app\models\JadwalRapatTempat;
use kartik\widgets\DateTimePicker;
use kartik\widgets\Select2;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Modal;
use yii\helpers\ArrayHelper;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="agenda-kegiatan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_rapat')->textarea(['rows' => 1,'readonly'=> true]) ?>

    <div class="row">
    <div class="col-md-6">
            <?= $form->field($model2, 'waktu_mulai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Waktu Mulai Sewa'],
                'pluginOptions' => [
                    'autoclose' => true
                ]
            ])->label('Waktu Mulai') ?>

        </div>
        <div class="col-md-6">
            <?= $form->field($model2, 'waktu_selesai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Waktu Selesai Sewa'],
                'pluginOptions' => [
                    'autoclose' => true
                ]
            ])->label('Waktu Selesai') ?>
        </div>
    </div>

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
                'options' => ['placeholder' => 'Pilih Ruangan Rapat'],

            ])
            ?>
        </div>

        <div class="col-md-3 col-12">
            <?= $form->field($model2, 'jumlah_peserta')->textInput() ?>
        </div>
    </div>
    
    <?= Html::submitButton('Tambah Makanan', ['id' => 'tambah_form', 'class' => 'btn btn-success']) ?>
    
    <div id="field_makanan">


    </div>
    
    <?= $form->field($model2, 'catatan')->textarea(['rows' => 6]) ?>
    
    <?php ActiveForm::end(); ?>
    
</div>


<?php
$script = <<< JS
    var form = 0;

    $('#tambah_form').click((event) => {
        event.preventDefault();
        
        addMakanan();

    })

    function nomorMakananReset(){
        var nomor = 1;
        $('.nomor_makanan').each(function() {
            $(this).empty()
            $(this).html(nomor)
            nomor++;
        })
    }

    function addMakanan(){
        form++;
        var f = '<div class="row" id="form_'+form+'">' +    
                '<div class="col-12"><hr></div>' +
                '<div class="col-12"><label class="control-label">Makanan - <span class="nomor_makanan"></span></label></div>' +
                '<div class="col-6  field-dynamicmodel-makanan"> <select placeholder="Makanan" type="text" id="dynamicmodel-makanan_'+form+'" class="form-control model-makanan" name="DynamicModel[makanan][]"><option disabled selected value> -- Pilih Jenis Makanan -- </option><option>Nasi Kotak</option> <option>Kue Kotak</option> </select></div>' + 
                '<div class="col-6"><div class="input-group"><input placeholder="Harga" type="text" id="dynamicmodel-harga_'+form+'" class="form-control" name="DynamicModel[harga][]"readonly><div class="input-group-append">' 
                + '<a data-value='+form+' href="javascript:void(0)" class="btn btn-danger delete_form"><i class="fas fa-trash"></i></a></div></div></div>' +
                '</div>';

        $('#field_makanan').append(f);
        nomorMakananReset();
        // removeLastMakanan()
    }

    $(document).on('click', '.delete_form', function(){ 
        console.log('tekan')
        $('#form_' + $(this).data('value')).remove();
        nomorMakananReset();
        return false;    
    });
    
 

    addMakanan();

    $(document).on('change', '.model-makanan',function(e) {
        var id = $(this).attr('id')
        var value = $(this).val()
        var idNumber = id.split("_")[1]
        if(value == "Nasi Kotak"){
            $('#dynamicmodel-harga_' + idNumber).val("3,000")
        }else if(value == "Kue Kotak"){
            $('#dynamicmodel-harga_' + idNumber).val("40,000")
        }else{
            $('#dynamicmodel-harga_' + idNumber).val('')
        }

    })

 JS;
$this->registerJs($script, View::POS_END);

?>
