<?php

namespace app\console;

use app\models\DataSubUnit;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Html as HtmlReader;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

date_default_timezone_set("Asia/Jakarta");

class InsertController extends Controller
{
	public function actionTambahDataSubUnit($file)
	{

		$reader = IOFactory::createReader('Xlsx');
            
            $reader->setReadDataOnly(TRUE);
            $spreadsheet = $reader->load(Yii::getAlias('@app/console/file/sub_unit/'.$file.'.xlsx'));
            $worksheet = $spreadsheet->getActiveSheet();

            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

            $data = array();

            for ($row = 1; $row <= $highestRow; $row++)
            {
                $temp = array();
                for ($col = 1; $col <= $highestColumnIndex; $col++)
                {
                    $temp[] = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
                }

                if (1 === $row)
                {
                    // Header row. Save it in "$keys".
                    $keys = $temp;
                    continue;
                }
                // This is not the first row; so it is a data row.
                // Transform $temp into a dictionary and add it to $data.
                $data[] = array_combine($keys, $temp);
            }

            if($data)
            {
                $transaction = \Yii::$app->db->beginTransaction();
                try{
                    $count = 0;
                    foreach($data as $data){
                            $sub_unit = new DataSubUnit();
                            $sub_unit->kd_sub_unit = $data['kd_sub_unit'];
                            $sub_unit->sub_unit = $data['sub_unit'];

                            if(!$flag = $sub_unit->save()){
                                var_dump($sub_unit->errors);
                                $transaction->rollBack();
                            }else{
                                $count++;
                            }
                        
                    }
                    if($flag)
                    {
                        $transaction->commit();
						var_dump($count);
                    }


                }catch(Exception $e)
                {
                    $transaction->rollBack();
					var_dump('ali');
                }
            }

        

	}


	public function actionTambahDataAgenda($file)
    {
        $json = file_get_contents(Yii::getAlias('@app/console/file/'.$file.'.json'));

        foreach(json_decode($json) as $data)
        {
			$tgl = strtotime($data->tgl_deadline);
			$wkt = strtotime($data->jam);
			$tanggal = date("Y-m-d",$tgl);
			$waktu = date("H:i",$wkt);
        	$todolist_id = NULL;
        	$todolist = new \app\models\AgendaKegiatan();
        	$todolist->nama_rapat = $data->todo;
        	$todolist->tempat =(is_int($data->tempat) ? strval($data->tempat) : $data->tempat);
        	$todolist->tgl_kegiatan =($data->tgl_deadline == "NULL" ? 0 : strtotime($tanggal . $waktu));
        	$todolist->no_surat = ($data->no_surat == '' || is_null($data->no_surat)) ? "-" : (is_int($data->no_surat) ? strval($data->no_surat) :$data->no_surat);
        	$todolist->asal_surat = ($data->asal_surat == '' || is_null($data->asal_surat)) ? "-" : (is_int($data->asal_surat) ? strval($data->asal_surat) :$data->asal_surat);
        	$todolist->no_surat_bappeda = (is_int($data->no_surat_bappeda) ? strval($data->no_surat_bappeda) : $data->no_surat_bappeda );
        	$todolist->catatan = ($data->catatan == '' || is_null($data->catatan)) ? "-" : $data->catatan;

        	if($todolist->save())
        	{
        		$todolist_id = $todolist->id;
        		var_dump($todolist->nama_rapat.' done\n');

        		if(isset($data->disposisi))
        		{
        			$data_disposisi = \app\models\AgendaDataDisposisi::findOne(['nama_disposisi' => $data->disposisi]);

        			if(!$data_disposisi && ($data->disposisi != "" || $data->disposisi != NULL))
        			{
        				$data_disposisi = new \app\models\AgendaDataDisposisi();
        				$data_disposisi->nama_disposisi = $data->disposisi;

        				if(!$data_disposisi->save())
        				{
        					var_dump($data_disposisi->errors);
        				}
        			}

        			if($data_disposisi)
        			{
        				$disposisi = new \app\models\AgendaDisposisi();

        				$disposisi->id_agenda = $todolist_id;
        				$disposisi->id_disposisi = $data_disposisi->id;

        				if($disposisi->save())
        				{
        					var_dump($data_disposisi->nama_disposisi.' done\n');
        				}
        				else
        				{
        					var_dump($disposisi->errors);
        				}
        			}
        		}

        		if(isset($data->disposisi2))
        		{
        			$data_disposisi = \app\models\AgendaDataDisposisi::findOne(['nama_disposisi' => $data->disposisi2]);

        			if(!$data_disposisi && ($data->disposisi2 != "" || $data->disposisi2 != NULL))
        			{
        				$data_disposisi = new \app\models\AgendaDataDisposisi();
        				$data_disposisi->nama_disposisi = $data->disposisi2;

        				if(!$data_disposisi->save())
        				{
        					var_dump($data_disposisi->errors);
        				}
        			}

        			if($data_disposisi)
        			{
        				$disposisi = new \app\models\AgendaDisposisi();

        				$disposisi->id_agenda = $todolist_id;
        				$disposisi->id_disposisi = $data_disposisi->id;

        				if($disposisi->save())
        				{
        					var_dump($data_disposisi->nama_disposisi.' done\n');
        				}
        				else
        				{
        					var_dump($disposisi->errors);
        				}
        			}
        		}

        		if(isset($data->disposisi3))
        		{
        			$data_disposisi = \app\models\AgendaDataDisposisi::findOne(['nama_disposisi' => $data->disposisi3]);

        			if(!$data_disposisi && ($data->disposisi3 != "" || $data->disposisi3 != NULL))
        			{
        				$data_disposisi = new \app\models\AgendaDataDisposisi();
        				$data_disposisi->nama_disposisi = $data->disposisi3;

        				if(!$data_disposisi->save())
        				{
        					var_dump($data_disposisi->errors);
        				}
        			}

        			if($data_disposisi)
        			{
        				$disposisi = new \app\models\AgendaDisposisi();

        				$disposisi->id_agenda = $todolist_id;
        				$disposisi->id_disposisi = $data_disposisi->id;

        				if($disposisi->save())
        				{
        					var_dump($data_disposisi->nama_disposisi.' done\n');
        				}
        				else
        				{
        					var_dump($disposisi->errors);
        				}
        			}
        		}

        		if(isset($data->disposisi4))
        		{
        			$data_disposisi = \app\models\AgendaDataDisposisi::findOne(['nama_disposisi' => $data->disposisi4]);

        			if(!$data_disposisi && ($data->disposisi4 != "" || $data->disposisi4 != NULL))
        			{
        				$data_disposisi = new \app\models\AgendaDataDisposisi();
        				$data_disposisi->nama_disposisi = $data->disposisi4;


        				if(!$data_disposisi->save())
        				{
        					var_dump($data_disposisi->errors);
        				}
        			}

        			if($data_disposisi)
        			{
        				$disposisi = new \app\models\AgendaDisposisi();

        				$disposisi->id_agenda = $todolist_id;
        				$disposisi->id_disposisi = $data_disposisi->id;

        				if($disposisi->save())
        				{
        					var_dump($data_disposisi->nama_disposisi.' done\n');
        				}
        				else
        				{
        					var_dump($disposisi->errors);
        				}
        			}
        		}

        		if(isset($data->disposisi5))
        		{
        			$data_disposisi = \app\models\AgendaDataDisposisi::findOne(['nama_disposisi' => $data->disposisi5]);

        			if(!$data_disposisi && ($data->disposisi5 != "" || $data->disposisi5 != NULL))
        			{
        				$data_disposisi = new \app\models\AgendaDataDisposisi();
        				$data_disposisi->nama_disposisi = $data->disposisi5;

        				if(!$data_disposisi->save())
        				{
        					var_dump($data_disposisi->errors);
        				}
        			}

        			if($data_disposisi)
        			{
        				$disposisi = new \app\models\AgendaDisposisi();

        				$disposisi->id_agenda = $todolist_id;
        				$disposisi->id_disposisi = $data_disposisi->id;

        				if($disposisi->save())
        				{
        					var_dump($data_disposisi->nama_disposisi.' done\n');
        				}
        				else
        				{
        					var_dump($disposisi->errors);
        				}
        			}
        		}

        		if(isset($data->nama_file))
        		{
        			if($data->nama_file != "" && $data->nama_file != "NULL")
	        		{
	    				$file = new \app\models\AgendaFile();
	    				// $nama_file = Yii::$app->getSecurity()->generateRandomString(32);
						$nama_file = hash('sha256', bin2hex(random_bytes(strlen(preg_replace('/[^A-Za-z0-9.-]/', '_',$data->nama_file)))));
						$nama_file = $nama_file.Yii::$app->saveFile->getExtensionByName($data->nama_file, $data->nama_file, ['.pdf']);
	    				$file->id_kegiatan = $todolist_id;
	    				$file->mime_type = "application/pdf";
	    				$file->nama_file = $nama_file;
	    				$file->nama_file_asli = $data->nama_file;

	    				if($file->save())
	    				{
							// rename("../web/uploads/{$file->nama_file}" , "../web/uploads/{$nama_file}");
	    					var_dump($file->nama_file.' => '.$file->nama_file_asli.' done\n');
	    				}
	    				else
	    				{
	    					var_dump($file->errors);
	    				}
	        		}
        		}
        	}
        	else
        	{
        		var_dump($todolist->errors);
        	}
        }
    }
}
