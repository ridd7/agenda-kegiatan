<?php

namespace app\console;

use Yii;
use yii\console\ExitCode;
use yii\console\Controller;
use yii\helpers\FileHelper;
use yii\helpers\Inflector;

class StorageController extends Controller
{
	public function actionPindahStorage()
    {
    	$model = \app\models\AgendaFile::find()->all();
		$file_count = count($model);
		$file_counter = 0;

		foreach($model as $model)
		{
            $file = Yii::getAlias('@app/web/uploads/'.$model->nama_file_asli);

            if(file_exists($file))
            {
            	$basename = basename($file);
	        	$mime_type = FileHelper::getMimeType($file, null, true);

				$stream = fopen($file, 'r+');
		        var_dump(Yii::$app->FileAgenda->writeStream($model->nama_file, $stream, ['ContentType' => $mime_type]));
		        fclose($stream);

		        if(Yii::$app->FileAgenda->has($model->nama_file))
		        {
		        	$file_counter++;
            		var_dump($model->nama_file);
		        }
            }
		}
		
		var_dump('total file : '.$file_count);
        var_dump('total file counter : '.$file_counter);
    }
}