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


    <?php if (!$model->isNewRecord) {
        $model_makan = JadwalRapatKonsumsi::find()->where(['id_rapat' => $model->id])->all();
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

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'waktu_mulai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Waktu Mulai Sewa', 'id' => 'waktu_mulai'],
                'pluginOptions' => [
                    'format' => 'd-m-yyyy hh:ii',
                    'autoclose' => true,

                ]
            ])->label('Waktu Mulai') ?>

        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'waktu_selesai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Waktu Selesai Sewa', 'id' => 'waktu_selesai'],
                'pluginOptions' => [
                    'format' => 'd-m-yyyy hh:ii',
                    'autoclose' => true,
                ]
            ])->label('Waktu Selesai') ?>
        </div>
    </div>

    <div class="row" id='alert'>
    </div>

    <?php

    ?>
    <?= Html::submitButton('Tambah Makanan', ['id' => 'tambah_form', 'class' => 'btn btn-success']) ?>

    <div id="field_makanan">

    </div>

    <hr>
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

    <?= $form->field($model, 'catatan')->textarea(['placeholder' => 'Catatan Yang Dipilih', 'rows' => 3, 'id' => 'form_catat'])->label('Hasil Pilihan'); ?>

    <div id="in_catatan">


    </div>

    <?php if (!$model->isNewRecord) {
        if (is_array($file_rapat)) {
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
    }
    ?>

    <?php echo '<label class="control-label">Upload File</label>';
    echo FileInput::widget([
        'model' => $file_rapats,
        'attribute' => 'nama_file_asli[]',
        'name' => 'nama_file_asli[]',
        'options' => ['multiple' => true],
        'pluginOptions' => [
            'deleteUrl' => '?r=jadwal-rapat/hapus-berkas-ajax',
            'initialPreview' => (!$model->isNewRecord && is_array($file_rapat) ? $file : []),
            'initialPreviewConfig' => (!$model->isNewRecord && is_array($file_rapat) ? $jsonfile : []),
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

// $field = trim(preg_replace('/\s\s+/', ' ', $field_catatan));
// $fields = str_replace(array("\r\n", "\r", "\n"), "", $field);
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

    function checkSelect(){
        var f = '{$field_al}' + '{$field_alert}';
        if($('#waktu_mulai').val()!= '' && $('#waktu_selesai').val()!= '' && $('#tempat').val()!= '') {
            let data =  new FormData()
            data.append('waktu_mulai', $('#waktu_mulai').val())
            data.append('waktu_selesai', $('#waktu_selesai').val())
            data.append('tempat', $('#tempat').val())
            fetch(
                "{$waktu}",{
                    method:"POST",
                    body : data
                })
                .then((response) => response.json())
                .then((result) => {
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
        if( $('#form_catat').html() != ""){
            $('#form_catat').append(', ' + value)
        }else{
            $('#form_catat').append(value)

        }
    })

 JS;
$this->registerJs($script, View::POS_END);

?>