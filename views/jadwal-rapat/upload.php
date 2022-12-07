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

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */
/** @var yii\widgets\ActiveForm $form */
?>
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

    <?php
    if (!empty($file_rapat)) {
        $file = [];
        $jsonfile = [];
        if (isset($file_rapat)) {
            if (($file_rapat)) {
                foreach ($file_rapat as $file_rapats) {
                    $file[] = $file_rapats->nama_file ? Yii::$app->FileAgenda->getPresignedUrl($file_rapats->nama_file) : [];
                    // $proposal_dasar[] = (Yii::$app->storageUsulan->has($proposal_usulan->nama_file)) ? Url::base().'/data/usulan/'.$proposal_usulan->nama_file : $proposal_usulan->nama_file_asli;
                    $jsonfile[] = [
                        'filetype' => $file_rapats->mime_type, 'type' => ($file_rapats->mime_type == 'application/pdf') ? 'pdf' : (($file_rapats->mime_type == 'video/mp4' || $file_rapats->mime_type == 'video/3gpp') ? 'video' : 'image'), 'caption' => $file_rapats->nama_file_asli, 'key' => $file_rapats->mime_type, 'key' =>  $file_rapats->id,
                    ];
                }
            }
        }
    }

    ?>


    <?php echo '<label class="control-label">Upload File Pendukung</label>';
    echo FileInput::widget([
        'model' => $file_rapats,
        'attribute' => 'nama_file_asli[]',
        'name' => 'nama_file_asli[]',
        'options' => ['multiple' => true],
        'pluginOptions' => [
            'deleteUrl' => '?r=jadwal-rapat/hapus-berkas-ajax',
            'initialPreview' => (!empty($file_rapat) ? $file : []),
            'initialPreviewConfig' => (!empty($file_rapat) ? $jsonfile : []),
            'showCancel' => false,
            'maxFileCount' => 10,
            'initialPreviewAsData' => true,
            'overwriteInitial' => false,
            'showUpload' => false,
            'showRemove' => true,
            'browseLabel' => 'Cari File',
            'dropZoneTitle' => 'Search or Drops File Here'
        ]


    ]);
    ?>



    <?php ActiveForm::end(); ?>
    <?php Pjax::end() ?>


</div>

<?php
$formx = $form->field($file_rapats, 'keterangan')->textInput(['maxlength' => true]);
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

$field = trim(preg_replace('/\s\s+/', ' ', $formx));
$fields = str_replace(array("\r\n", "\r", "\n"), "", $field);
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
            $('#dynamicmodel-harga_' + idNumber).val(addCommas(45000))
        }else if(value == "Kue Kotak"){
            $('#dynamicmodel-harga_' + idNumber).val(addCommas(35000))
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