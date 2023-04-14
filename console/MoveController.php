<?php

namespace app\console;

use app\models\DataSubUnit;
use Yii;
use yii\console\ExitCode;
use yii\console\Controller;
use yii\helpers\FileHelper;
use yii\helpers\Inflector;

class MoveController extends Controller
{
	public function actionPemetaanPegawai()
    {
    	$model = \app\models\Pegawai::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $data_disposisi = DataSubUnit::findOne(['sub_unit' => 'Badan Perencanaan Pembangunan Daerah']);
            $model->id_sub_unit = $data_disposisi->id;
            $model->save();
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }

    public function actionPemetaanDataDisposisi()
    {
    	$model = \app\models\AgendaDataDisposisi::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $data_disposisi = DataSubUnit::findOne(['sub_unit' => 'Badan Perencanaan Pembangunan Daerah']);
            $model->id_sub_unit = $data_disposisi->id;
            $model->save();
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }

    public function actionPemetaanDataPegawaiBidang()
    {
    	$model = \app\models\PegawaiBidang::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $data_disposisi = DataSubUnit::findOne(['sub_unit' => 'Badan Perencanaan Pembangunan Daerah']);
            $model->id_sub_unit = $data_disposisi->id;
            $model->save();
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }

    public function actionPemetaanDataPegawaiJabatan()
    {
    	$model = \app\models\PegawaiJabatan::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $data_disposisi = DataSubUnit::findOne(['sub_unit' => 'Badan Perencanaan Pembangunan Daerah']);
            $model->id_sub_unit = $data_disposisi->id;
            $model->save();
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }

    public function actionPemetaanDataTempatRapat()
    {
    	$model = \app\models\JadwalRapatTempat::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $data_disposisi = DataSubUnit::findOne(['sub_unit' => 'Badan Perencanaan Pembangunan Daerah']);
            $model->id_sub_unit = $data_disposisi->id;
            $model->save();
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }

    public function actionPemetaanDataAgendaKegiatan()
    {
    	$model = \app\models\AgendaKegiatan::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $data_disposisi = DataSubUnit::findOne(['sub_unit' => 'Badan Perencanaan Pembangunan Daerah']);
            $model->id_sub_unit = $data_disposisi->id;
            $model->save();
            $file_counter++;
            var_dump($model->nama_rapat);
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }

    public function actionPemetaanDataJadwalRapat()
    {
    	$model = \app\models\JadwalRapat::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $data_disposisi = DataSubUnit::findOne(['sub_unit' => 'Badan Perencanaan Pembangunan Daerah']);
            $model->id_sub_unit = $data_disposisi->id;
            $model->save();
            $file_counter++;
            var_dump($model->nama_rapat);
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }
}