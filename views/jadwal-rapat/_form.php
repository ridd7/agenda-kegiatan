<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\widgets\DateTimePicker;
use app\models\JadwalRapatTempat;
use kartik\widgets\FileInput;
use kartik\select2\Select2;
use kartik\widgets\FileInput as WidgetsFileInput;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="jadwal-rapat-form">
    <?php Pjax::begin(['id' => 'hidden']) ?>
    <?php $form = ActiveForm::begin(['id' => 'form_agenda']); ?>

    <?= $form->field($model, 'id_kegiatan')->textInput() ?>

    <?= $form->field($model, 'nama_rapat')->textInput(['maxlength' => true]) ?>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'waktu_mulai')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Waktu Mulai Sewa'],
                'pluginOptions' => [
                    'autoclose' => true
                ]
            ])->label('Waktu Mulai') ?>

        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'waktu_selesai')->widget(DateTimePicker::classname(), [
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
            <?= $form->field($model, 'jumlah_peserta')->textInput() ?>
        </div>
    </div>



    <?php

    ?>
    <?= Html::submitButton('Tambah Makanan', ['id' => 'tambah_form', 'class' => 'btn btn-success']) ?>

    <div id="field_makanan">

    </div>


    <?php
    // echo '<label class="control-label">Upload File Rapat</label>';
    // echo FileInput::widget([
    //     'model' => $model_file,
    //     'attribute' => 'nama_file_asli[]',
    //     'options' => ['multiple' => true]
    // ]);
    ?>
    <?= $form->field($model, 'catatan')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'status')->textInput() ?>


    <?php ActiveForm::end(); ?>
    <?php Pjax::end() ?>

</div>


<?php

// $field = $form->field($model_makanan,"makanan")->textInput()->label("Nama Makanan") . "<br>" . $form->field($model_makanan,"harga")->textInput()->label("Harga Makanan");
$field_m = '<div class="col-6  field-dynamicmodel-makanan"> <select placeholder="Makanan" type="text" id="dynamicmodel-makanan" class="form-control" name="DynamicModel[makanan][]"><option disabled selected value> -- Pilih Jenis Makanan -- </option><option>Nasi Kotak</option> <option>Kue Kotak</option> </select></div>';

$field_h = '<div class="col-6"><div class="input-group"><input placeholder="Harga" type="text" id="dynamicmodel-harga" class="form-control" name="DynamicModel[harga][]"><div class="input-group-append">';

$script = <<< JS
    var form = 0;

    $('#tambah_form').click((event) => {
        event.preventDefault();
        console.log("Kepencet")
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
                '<div class="col-12"><label class="control-label">Makanan - <span class="nomor_makanan"></span></label    ></div>' +
                '{$field_m}' +
                '{$field_h}' + '<a data-value='+form+' href="javascript:void(0)" class="btn btn-danger delete_form"><i class="fas fa-trash"></i></a></div></div></div>' +
                '</div>';

        $('#field_makanan').append(f);
        nomorMakananReset();
        // removeLastMakanan()
    }

    $(document).on('click', '.delete_form', function(){ 
        console.log("TEKAN");
        console.log($(this).data('value'))
        $('#form_' + $(this).data('value')).remove();
        nomorMakananReset();
        return false;    
    }); 

    addMakanan();

 JS;
$this->registerJs($script, View::POS_END);

?>