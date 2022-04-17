<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use Carbon\Carbon;
/* @var $this yii\web\View */
/* @var $model app\models\TodoList */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Todo Lists', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="mx-0">
    <div class="card shadow mb-4">
        <div class="card-header py-3" style='color: white;background-image: url("img/backgroundxx.png")'>
            <h6 class="m-0 font-weight-bold" style="color: white;"><b>Catatan Kegiatan Rapat</b></h6>
        </div>
         <div class="card-body" style="background-image: url('img/background2.png');color: black">
            <p>
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </p>

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'todo',
                    'asal_surat',
                    'no_surat',
                    'no_surat_bappeda',
                    [
                        "attribute" => "Tanggal Input",
                        "value" => function ($data) {
                            if ($data->tgl_input == Null) {
                                return "";
                            } else {
                            	$dt = Carbon::create($data->tgl_input);
                            	return $dt->locale('id')->isoFormat('dddd, Do MMMM YYYY');
                                //return Yii::$app->formatter->asDate($data->tgl_input, 'dd-MM-Y');
                            }
                        }
                    ],
                    'tempat',
                    [
                        "attribute" => "Tanggal Acara",
                        "value" => function ($data) {
                            if ($data->tgl_deadline == Null) {
                                return "";
                            } else {
                                $dt = Carbon::create($data->tgl_deadline);
                                return $dt->locale('id')->isoFormat('dddd, Do MMMM YYYY');
                            }
                        }
                    ],

                    [
                        "attribute" => "Jam",
                        'value' => function($data){
                            if($data->jam == ":"){
                                return "";
                            }else{
                                return $data->jam . " WIB";    
                            }
                            
                        }
                    ],
                    
                    [
                        "attribute" => "Disposisi",
                        "value" => function ($data) {
                            if ($data->disposisi != '' && $data->disposisi2 == '' && $data->disposisi3 == '' && $data->disposisi4 == '' && $data->disposisi5 == '') {
                                return $data->disposisi;
                            }else if($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 == '' && $data->disposisi4 == '' && $data->disposisi5 == ''){
                                return $data->disposisi . "dan" . $data->disposisi2;
                            }else if($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 != '' && $data->disposisi4 == '' && $data->disposisi5 == ''){
                                return $data->disposisi . ", " . $data->disposisi2 . "dan " . $data->disposisi3;
                            }else if($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 != '' && $data->disposisi4 != '' && $data->disposisi5 == ''){
                                return $data->disposisi . ", " . $data->disposisi2 . ", " . $data->disposisi3 . "dan " . $data->disposisi4;
                            }else if($data->disposisi != '' && $data->disposisi2 != '' && $data->disposisi3 != '' && $data->disposisi4 != '' && $data->disposisi5 != ''){
                                return $data->disposisi . ", " . $data->disposisi2 . ", " . $data->disposisi3 . ", " . $data->disposisi4 . "dan " . $data->disposisi5;
                            }
                        }
                    ],
                    'catatan',
                ],
            ]) ?>
        </div>
    </div>
</div>