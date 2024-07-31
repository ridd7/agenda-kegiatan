<?php

use app\models\JadwalRapatFile;
use app\models\JadwalRapatKonsumsi;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\widgets\DateTimePicker;
use app\models\JadwalRapatTempat;
use app\models\PegawaiBidang;
use kartik\widgets\FileInput;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\widgets\Pjax;
use kartik\number\NumberControl;
use yii\helpers\Url;
use mdm\admin\components\Helper;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */
/** @var yii\widgets\ActiveForm $form */
?>
<?php \dominus77\sweetalert2\Alert::widget(['useSessionFlash' => true]); ?>

<div class="jadwal-rapat-form">
    <?php Pjax::begin(['id' => 'hidden']) ?>
    <?php $form = ActiveForm::begin(['id' => 'form_agenda']); ?>

    <?php if (!$old_makanan->isNewRecord) {
        $model_makan = JadwalRapatKonsumsi::find()->where(['id_rapat' => $id])->all();
        $model_makanan->sumber_dana = $old_makanan->sumber_dana;
        $arrMakanan = [];
        foreach ($model_makan as $mod) {
            $temp = [];
            $temp['makanan'] = $mod->nama_makanan;
            $temp['harga'] = $mod->harga_satuan;
            array_push($arrMakanan, $temp);
        }
        $arrMakananJson = json_encode($arrMakanan);
    } else {
        $arrMakanan = [];
        $arrMakananJson = json_encode($arrMakanan);
    }
    ?>

    <?= $form->field($model_makanan, 'sumber_dana')->widget(Select2::classname(), [
        'name' => 'Sumber Anggaran',
        'data' => ArrayHelper::map(
            PegawaiBidang::find()->all(),
            'nama_bidang',
            function ($model) {
                return 'Anggaran ' . $model['nama_bidang'];
            }
        ),
        'options' => ['placeholder' => 'Pilih Sumber Ruangan', 'id' => 'tempat'],

    ])->label('Sumber Anggaran')
    ?>

    <?= Html::submitButton('Tambah Jenis Makanan', ['id' => 'tambah_form', 'class' => 'btn btn-success']) ?> <div id="field_makanan">

    </div>

    <hr>

    <div class="row">
        <div class="col-md-5">
            <?php echo '<label class="control-label">Upload File Absensi</label>'; ?>

        </div>
        <div class="col-md-7">
            <?= $form->field($file_absensi, 'file_absensi[]')->fileInput(['multiple' => true])->label(false) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <?php echo '<label class="control-label">Upload File Video Rapat </label>'; ?>

        </div>
        <div class="col-md-7">
            <?= $form->field($file_video, 'file_video[]')->fileInput(['multiple' => true])->label(false) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <?php echo '<label class="control-label">Upload File Notulensi</label>'; ?>

        </div>
        <div class="col-md-7">
            <?= $form->field($file_notulensi, 'file_notulensi[]')->fileInput(['multiple' => true])->label(false) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <?php echo '<label class="control-label">Upload File Deskripsi Hasil Rapat</label>'; ?>

        </div>
        <div class="col-md-7">
            <?= $form->field($file_hasil_rapat, 'file_hasil_rapat[]')->fileInput(['multiple' => true])->label(false) ?>

        </div>
    </div>

    <?php ActiveForm::end(); ?>
    <?php Pjax::end() ?>


</div>

<?php
// $field = $form->field($model_makanan,"makanan")->textInput()->label("Nama Makanan") . "<br>" . $form->field($model_makanan,"harga")->textInput()->label("Harga Makanan");
$field_m = '<div class="col-6  field-dynamicmodel-makanan"> <select placeholder="Makanan" type="text" id="dynamicmodel-makanan" class="form-control" name="DynamicModel[makanan][]"><option disabled selected value> -- Pilih Jenis Makanan -- </option><option>Nasi Kotak</option> <option>Kue Kotak</option> </select></div>';
$field_h = '<div class="col-6"><div class="input-group"><input placeholder="Harga" type="number" id="dynamicmodel-harga" class="form-control" name="DynamicModel[harga][]"readonly><div class="input-group-append">';
$field_al = '<div class="col-md-6" id = "form_alert"><p class="badge badge-pill badge-danger"><i class="fas fa-exclamation-triangle"></i>Jam Penggunaan Ruang Rapat Sudah Dipesan</p></div>';
$field_alert = '<div class="col-md-6" id = "form_alerts"><p class="badge badge-pill badge-danger"><i class="fas fa-exclamation-triangle"></i>Jam Penggunaan Ruang Rapat Sudah Dipesan</p></div>';
// $fieldx = $form->field($model_makanan, 'makanan[]')->dropDownList(
//             ['Nasi Kotak' => 'Nasi Kotak', 'Kue Kotak' => 'Kue Kotak'],
//             ['prompt' => 'Select']
//         )->label(false);

// $fieldha = $form->field($model_makanan, 'harga[]')->widget(NumberControl::classname(), [
//     'maskedInputOptions' => [
//         'allowMinus' => false
//     ],
// ]);


// $fieldharg= trim(preg_replace('/\s\s+/', ' ', $fieldha));
// $fieldharga = str_replace(array("\r\n","\r", "\n"),"",$fieldharg);
$waktu = Url::toRoute(['jadwal-rapat/check-time']);


$script = <<< JS
    var form = 0;
    var makananModel = {$arrMakananJson} 
    console.log(makananModel)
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
    
    ans = Array.isArray(makananModel)
    if(!ans){
        addMakanan()
    }else{
    for (let makans in makananModel) {
        form++;
        var f = '<div class="row" id="form_'+form+'">' +    
                '<div class="col-12"><hr></div>' +
                '<div class="col-12"><label class="control-label">Makanan - <span class="nomor_makanan"></span></label></div>' +
                '<div class="col-6  field-dynamicmodel-makanan"> <select placeholder="Makanan" type="text" id="dynamicmodel-makanan_'+form+'" class="form-control model-makanan" name="DynamicModel[makanan][]"><option disabled selected value> -- Pilih Jenis Makanan -- </option><option>Nasi Kotak</option> <option>Kue Kotak</option> </select></div>' + 
                '<div class="col-6"><div class="input-group"><input placeholder="Harga" type="text" id="dynamicmodel-harga_'+form+'" class="form-control" name="DynamicModel[harga][]"readonly><div class="input-group-append">' 
                + '<a data-value='+form+' href="javascript:void(0)" class="btn btn-danger delete_form"><i class="fas fa-trash"></i></a></div></div></div>' +
                '</div>';
            $('#field_makanan').append(f);
            $('#dynamicmodel-makanan_' + form).val((makananModel[makans].makanan))
            $('#dynamicmodel-harga_' + form).val((addCommas(makananModel[makans].harga)))
        }
    }



    $(document).on('click', '.delete_form', function(){ 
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
            $('#dynamicmodel-harga_' + idNumber).val(addCommas(35000))
        }else if(value == "Kue Kotak"){
            $('#dynamicmodel-harga_' + idNumber).val(addCommas(17000))
        }else{
            $('#dynamicmodel-harga_' + idNumber).val('')
        }

    })
    
    function addCommas(nStr){
        nStr += '';
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        return x1 + x2
    }

 JS;
$this->registerJs($script, View::POS_END);

?>