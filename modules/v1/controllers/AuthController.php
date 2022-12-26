<?php

namespace app\modules\v1\controllers;


use Yii;
use yii\web\UploadedFile;
use yii\rest\Controller;
use app\models\LoginForm;
use yii\filters\VerbFilter;
use yii\web\UnauthorizedHttpException;
use app\helpers\BehaviorsFromParamsHelper;
use app\models\AgendaDataDisposisi;
use app\models\AgendaDisposisi;
use app\models\AgendaFile;
use app\models\AgendaKegiatan;
use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatKonsumsi;
use app\models\JadwalRapatTempat;
use app\models\Pegawai;
use app\models\TodoList;
use app\models\User;
use app\models\Users;
use yii\data\ArrayDataProvider;
use yii\helpers\ArrayHelper;

date_default_timezone_set("Asia/Jakarta");
/**
 * Auth Controller API
 */
class AuthController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors = BehaviorsFromParamsHelper::behaviors($behaviors);
        $behaviors['authenticator'] = [
            'class' => \bizley\jwt\JwtHttpBearerAuth::class,
            'optional' => [
                'login',
            ],
        ];
        $behaviors['verbs'] = [
            'class' => VerbFilter::className(),
            'actions' => [
                'masuk' => ['post'],
                'data' => ['post'],
            ],
        ];

        return $behaviors;
    }

    public function actionLogin()
    {
        $model = new LoginForm();
        if ($model->load(Yii::$app->getRequest()->getBodyParams(), '')) {
            if ($model->login()) {
                $user = Yii::$app->user->identity;
                $id = Yii::$app->user->id;
                $value = Yii::$app->authManager->getRolesByUser(Yii::$app->user->id);
                $role = end($value)->name;
                $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
                if ($pegawai) {
                    $nama_pegawai = $pegawai->nama_pegawai;
                } else {
                    $nama_pegawai = null;
                }
                $response = [
                    'username' => $user->username,
                    'email' => $user->email,
                    'isSuccess' => 200,
                    'role' => $role,
                    'id' => $id,
                    'nama_pegawai' => $nama_pegawai,
                    'message' => 'login berhasil!',
                    'token' => User::generateJwtToken(Yii::$app->user->identity->id),
                ];
                return $response;
            } else {
                $response = [
                    'isSuccess' => 400,
                    'message' => 'Username atau Password Salah'
                ];
                return $response;
            }
        } else {
            throw new UnauthorizedHttpException('Login Gagal.');
        }
    }

    public function actionGetFile()
    {
        $hasil = [];
        $model = JadwalRapatFile::findAll(['jadwal_rapat_id' => $this->request->post('id')]);
        foreach($model as $file){
            if(Yii::$app->FileAgenda->has($file->nama_file)){
                array_push($hasil,[
                    'id' => $file->id,
                    'url_file' => Yii::$app->FileAgenda->getPresignedUrl($file->nama_file),
                    'nama_file' => $file->nama_file_asli,
                    'mime_type' => $file->mime_type,
                    'keterangan' => $file->keterangan
                ]);
            }
            
        }

        $provider = new ArrayDataProvider([
            'allModels' => $hasil,
            'pagination' => false,
        ]);

        return $provider;
    }


    public function actionMasuk()
    {
        return $this->asJson([
            'data' => 'hello world',
            'message' => 100,
        ]);
    }

    public function actionGetRapatOrang()
    {
        $hasil = [];
        $agenda = JadwalRapat::findAll(['created_by' => $this->request->post('id')]);
        foreach ($agenda as $agendas) {
            $filek = [];
            $konsum_ = 0;
            $harga = 1;
            $jam_mulai = date("H:i", $agendas->waktu_mulai);
            $jam_selesai = date("H:i", $agendas->waktu_selesai);
            $agendas->waktu_mulai = date("Y-m-d", $agendas->waktu_mulai);
            $agendas->waktu_selesai = date("Y-m-d", $agendas->waktu_selesai);
            $tempat = JadwalRapatTempat::findOne(['id' => $agendas->id_tempat]);
            $konsumsi = JadwalRapatKonsumsi::findAll(['id_rapat' => $agendas->id]);
            foreach ($konsumsi as $konsum) {
                if ($konsum) {
                    $harga = $konsum->harga_satuan * $agendas->jumlah_peserta;
                    $konsum_ += $harga;
                }
            }
            $files = JadwalRapatFile::findAll(['jadwal_rapat_id' => $agendas->id]);
            foreach ($files as $file) {
                if (Yii::$app->FileAgenda->has($file->nama_file)) {
                    array_push($filek, [
                        'url_file' => Yii::$app->FileAgenda->getPresignedUrl($file->nama_file),
                        'nama_file' => $file->nama_file_asli
                    ]);
                }
            }

            $temp = [];
            $temp = [
                'id' => $agendas->id,
                'nama_rapat' => $agendas->nama_rapat,
                'waktu_mulai' => $agendas->waktu_mulai,
                'waktu_selesai' => $agendas->waktu_selesai,
                'jam_mulai' => $jam_mulai,
                'jam_selesai' => $jam_selesai,
                'tempat' => $tempat->nama_tempat,
                'total' => $konsum_,
                'status' => $agendas->status,
                'jumlah_peserta' => $agendas->jumlah_peserta,
                'file' => $filek,

            ];

            array_push($hasil, $temp);
        }


        $provider = new ArrayDataProvider([
            'allModels' => $hasil,
            'pagination' => false,
        ]);

        return $provider;
    }

    public function actionData()
    {
        return $this->asJson([
            'status' => 200,
            'name' => true,
        ]);
    }

    public function actionUbah()
    {
        $model = User::findOne(['username' => $this->request->post('NIP')]);
        $model->setPassword($this->request->post('password'));

        if ($model->save()) {
            return $this->asJson([
                'status' => 200,
                'Message' => 'Password Berhasil Diubah',
            ]);
        } else {
            return $this->asJson([
                'status' => 300,
                'Message' => $model->errors,
            ]);
        }
    }

    public function actionInsertRapat()
    {
        $nama_rapat = $this->request->post('nama_rapat');
        $ruang_rapat = $this->request->post('ruang_rapat');
        $tanggal = $this->request->post('tanggal');
        $waktu_mulai = $this->request->post('waktu_mulai');
        $waktu_selesai = $this->request->post('waktu_selesai');
        $jumlah_peserta = $this->request->post('jumlah_peserta');
        $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $ruang_rapat]);
        $model = new JadwalRapat();
        $model->attributes = [
            'nama_rapat' => $nama_rapat,
            'id_tempat' => $tempat->id,
            'jumlah_peserta' => $jumlah_peserta,
            'waktu_mulai' => strtotime($tanggal . $waktu_mulai),
            'waktu_selesai' => strtotime($tanggal . $waktu_selesai),
            'status' => 1,
        ];
        if ($model->save()) {
            return $this->asJson([
                'status' => 200,
                'message' => 'Berhasil Menjadwalkan Ruang Rapat',

            ]);
        } else {
            return $this->asJson([
                'status' => 400,
                'message' => 'Gagal Menjadwalkan Ruang Rapat',

            ]);
        }
    }

    public function actionGetAgenda()
    {
        $hasil = [];
        $agenda = AgendaKegiatan::find()->all();
        foreach ($agenda as $agendas) {
            $jam = date("H:i", $agendas->tgl_kegiatan);
            $agendas->tgl_kegiatan = date("Y-m-d", $agendas->tgl_kegiatan);
            $temp = [];
            $file_model = AgendaFile::find()->where(['id_kegiatan' => $agendas->id])->all();
            $filek = [];
            $disposisi = ArrayHelper::getColumn($agendas->getDisposisi()->asArray()->all(), 'id_disposisi');
            $disposisi = AgendaDataDisposisi::findAll(['id' => $disposisi]);
            $disposisi = ArrayHelper::getColumn($disposisi, 'nama_disposisi');
            foreach ($file_model as $file) {
                if (Yii::$app->FileAgenda->has($file->nama_file)) {
                    array_push($filek, [
                        'url_file' => Yii::$app->FileAgenda->getPresignedUrl($file->nama_file),
                        'nama_file' => $file->nama_file_asli
                    ]);
                };
            }

            $temp = [
                'id' => $agendas->id,
                'nama_rapat' => $agendas->nama_rapat,
                'tgl_kegiatan' => $agendas->tgl_kegiatan,
                'asal_surat' => $agendas->asal_surat,
                'tempat' => $agendas->tempat,
                'jam' => $jam,
                'catatan' => $agendas->catatan,
                'disposisi' => $disposisi,
                'file' => $filek,

            ];

            array_push($hasil, $temp);
        }


        $provider = new ArrayDataProvider([
            'allModels' => $hasil,
            'pagination' => false,
        ]);

        return $provider;
    }

    public function actionUploadFile()
    {
        $id = $this->request->post('id');
        $file_absensi = $this->request->post('file_absensi');
        $file_absensi_ = json_decode($file_absensi);
        $file_video = $this->request->post('file_video');
        $file_video_ = json_decode($file_video);
        $file_hasil_rapat = $this->request->post('file_hasil_rapat');
        $file_hasil_rapat_ = json_decode($file_hasil_rapat);
        $file_notulensi = $this->request->post('file_notulensi');
        $file_notulensi_ = json_decode($file_notulensi);
        foreach($file_absensi_ as $file_absen){
            $model = new JadwalRapatFile();
            $model->jadwal_rapat_id = $id;
            $model->nama_file = $file_absen->name_x;
            $model->nama_file_asli = $file_absen->name;
            $model->keterangan = 'Berkas Absensi';
            if($file_absen->type == "image"){
                $model->mime_type = 'image/jpeg';
            }else{
                $model->mime_type = $file_absen->type;

            }
            $model->save();
        };
        foreach($file_video_ as $file_vid){
            $model = new JadwalRapatFile();
            $model->jadwal_rapat_id = $id;
            $model->nama_file = $file_vid->name_x;
            $model->nama_file_asli = $file_vid->name;
            $model->keterangan = 'File Video Rapat';
            if($file_vid->type == "image"){
                $model->mime_type = 'image/jpeg';
            }else{
                $model->mime_type = $file_vid->type;

            }
            $model->save();
        };

        foreach($file_hasil_rapat_ as $file_hasil){
            $model = new JadwalRapatFile();
            $model->jadwal_rapat_id = $id;
            $model->nama_file = $file_hasil->name_x;
            $model->nama_file_asli = $file_hasil->name;
            $model->keterangan = 'Deskripsi Hasil Rapat';
            if($file_hasil->type == "image"){
                $model->mime_type = 'image/jpeg';
            }else{
                $model->mime_type = $file_hasil->type;

            }
            $model->save();
        };

        foreach($file_notulensi_ as $file_not){
            $model = new JadwalRapatFile();
            $model->jadwal_rapat_id = $id;
            $model->nama_file = $file_not->name_x;
            $model->nama_file_asli = $file_not->name;
            $model->keterangan = 'Berkas Notulensi';
            if($file_not->type == "image"){
                $model->mime_type = 'image/jpeg';
            }else{
                $model->mime_type = $file_not->type;

            }
            $model->save();
        };
        return $this->asJson([
            'status' => 200,
            'message' => 'Gagal Menjadwalkan Ruang Rapat',

        ]);
    }


    public function actionGetRapat()
    {
        $hasil = [];
        $agenda = JadwalRapat::find()->all();
        foreach ($agenda as $agendas) {
            $jam_mulai = date("H:i", $agendas->waktu_mulai);
            $jam_selesai = date("H:i", $agendas->waktu_selesai);
            $agendas->waktu_mulai = date("Y-m-d", $agendas->waktu_mulai);
            $agendas->waktu_selesai = date("Y-m-d", $agendas->waktu_selesai);
            $tempat = JadwalRapatTempat::findOne(['id' => $agendas->id_tempat]);
            $temp = [];
            $temp = [
                'id' => $agendas->id,
                'nama_rapat' => $agendas->nama_rapat,
                'waktu_mulai' => $agendas->waktu_mulai,
                'waktu_selesai' => $agendas->waktu_selesai,
                'jam_mulai' => $jam_mulai,
                'jam_selesai' => $jam_selesai,
                'tempat' => $tempat->nama_tempat,
                'jumlah_peserta' => $agendas->jumlah_peserta,

            ];

            array_push($hasil, $temp);
        }


        $provider = new ArrayDataProvider([
            'allModels' => $hasil,
            'pagination' => false,
        ]);

        return $provider;
    }
}
