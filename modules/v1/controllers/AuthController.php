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
use app\models\DataSubUnit;
use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatKonsumsi;
use app\models\JadwalRapatTempat;
use app\models\Pegawai;
use app\models\PegawaiBidang;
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
                $sub_unit = Yii::$app->manajemen->getIDSKPD();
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
                    'skpd' => Yii::$app->manajemen->getIDSKPD(),
                    'nama' => Yii::$app->manajemen->getNamaSKPD(),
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
        foreach ($model as $file) {
            if (Yii::$app->FileAgenda->has(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file)) {
                array_push($hasil, [
                    'id' => $file->id,
                    'url_file' => Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file),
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
                if (Yii::$app->FileAgenda->has(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file)) {
                    array_push($filek, [
                        'url_file' => Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file),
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
                'status' => $agendas->status,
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
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $nama_rapat = $this->request->post('nama_rapat');
        $ruang_rapat = $this->request->post('ruang_rapat');
        $tanggal = $this->request->post('tanggal');
        $waktu_mulai = $this->request->post('waktu_mulai');
        $waktu_selesai = $this->request->post('waktu_selesai');
        $jumlah_peserta = $this->request->post('jumlah_peserta');

        if (!$jumlah_peserta) {
            return $this->asJson([
                'status' => 400,
                'message' => 'Jumlah Peserta Tidak Boleh Kosong',

            ]);
        }

        $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $ruang_rapat]);
        $model = new JadwalRapat();
        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['<', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai)])->andWhere(['>', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => 300,
                'message' => 'Jadwal Ruang Rapat Sudah Ada'
            ]);
        }

        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 1])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['<', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai)])->andWhere(['>', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai)])->andWhere(['status' => 1])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 1])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => 300,
                'message' => 'Jadwal Ruang Rapat Sudah Ada'
            ]);
        }

        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 4])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['<', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai)])->andWhere(['>', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai)])->andWhere(['status' => 4])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 4])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => 300,
                'message' => 'Jadwal Ruang Rapat Sudah Ada'
            ]);
        }
        $model->attributes = [
            'nama_rapat' => $nama_rapat,
            'id_tempat' => $tempat->id,
            'id_sub_unit' => $sub_unit,
            'jumlah_peserta' => $jumlah_peserta,
            'waktu_mulai' => strtotime($tanggal . $waktu_mulai),
            'waktu_selesai' => strtotime($tanggal . $waktu_selesai),
            'status' => 1,
        ];
        if ($model->save()) {
            $model2 = new AgendaKegiatan();
            $model2->nama_rapat = $nama_rapat;
            $model2->tgl_kegiatan = strtotime($tanggal . $waktu_mulai);
            $model2->no_surat = "-";
            $model2->tempat = "Ruang Rapat Bappeda";
            $model2->asal_surat = "Bappeda Kota Medan";
            $model2->id_sub_unit = $sub_unit;
            $model2->id_jadwal = $model->id;
            $model2->save();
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

    public function actionGetLink()
    {
        $id = $this->request->post('id');
        $file = AgendaFile::findOne(['id_kegiatan' => $id]);
        if ($file) {
            $url = Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file);
            return $this->asJson([
                'status' => 200,
                'url' => $url,
            ]);
        } else {
            return $this->asJson([
                'status' => 400,
            ]);
        }
    }

    public function actionGetAgenda()
    {
        $hasil = [];
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $agenda = AgendaKegiatan::find()->where(['id_sub_unit' => $sub_unit])->all();
        foreach ($agenda as $agendas) {
            $jam = date("H:i", $agendas->tgl_kegiatan);
            $agendas->tgl_kegiatan = date("Y-m-d", $agendas->tgl_kegiatan);
            $temp = [];
            $file_model = AgendaFile::findOne(['id_kegiatan' => $agendas->id]);
            $filek = [];
            $disposisi = ArrayHelper::getColumn($agendas->getDisposisi()->asArray()->all(), 'id_disposisi');
            $disposisi = AgendaDataDisposisi::findAll(['id' => $disposisi]);
            $disposisi = ArrayHelper::getColumn($disposisi, 'nama_disposisi');
            if ($file_model) {
                array_push($filek, [
                    'url_file' => Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $file_model->nama_file),
                    'nama_file' => $file_model->nama_file_asli
                ]);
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

    public function actionGetAgendak()
    {
        $hasil = [];
        $tanggal = $this->request->post('tanggal');
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $day = strtotime($tanggal) + (3600 * 7);
        $day = date('Y-m-d', $day);
        $day = strtotime($day);
        $day_end = $day + (3600 * 24) - 1;
        $agenda = AgendaKegiatan::find()->where(['between', 'tgl_kegiatan', $day, $day_end])->andWhere(['id_sub_unit' => $sub_unit])->all();
        foreach ($agenda as $agendas) {
            $jam = date("H:i", $agendas->tgl_kegiatan);
            $agendas->tgl_kegiatan = date("Y-m-d", $agendas->tgl_kegiatan);
            $temp = [];
            $file_model = AgendaFile::findOne(['id_kegiatan' => $agendas->id]);
            $disposisi = ArrayHelper::getColumn($agendas->getDisposisi()->asArray()->all(), 'id_disposisi');
            $disposisi = AgendaDataDisposisi::findAll(['id' => $disposisi]);
            $disposisi = ArrayHelper::getColumn($disposisi, 'nama_disposisi');
            if ($file_model) {
                $nama_file = $file_model->nama_file_asli;
            } else {
                $nama_file = "";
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
                'file' => $nama_file,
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
        $anggaran = $this->request->post('anggaran');
        $konsumsi1 = $this->request->post('konsumsi1');
        $konsumsi2 = $this->request->post('konsumsi2');
        $file_absensi = UploadedFile::getInstancesByName('file_absensi');
        $file_video = UploadedFile::getInstancesByName('file_video');
        $file_rapat = UploadedFile::getInstancesByName('file_rapat');
        $file_notulensi = UploadedFile::getInstancesByName('file_notulensi');
        if ($konsumsi1) {
            $konsum = JadwalRapatKonsumsi::findOne(['id_rapat' => $id]);
            if ($konsum) {
                JadwalRapatKonsumsi::deleteAll(['id_rapat' => $id]);
            }
            $model = new JadwalRapatKonsumsi();
            $konsum = explode(' ', $konsumsi1);
            $model->nama_makanan = $konsum[0] . ' ' . $konsum[1];
            $model->harga_satuan = $konsum[3];
            $model->sumber_dana = $anggaran;
            $model->id_rapat = $id;
            if ($model->save()) {
                if ($konsumsi2) {
                    $model2 = new JadwalRapatKonsumsi();
                    $konsum2 = explode(' ', $konsumsi2);
                    $model2->nama_makanan = $konsum2[0] . ' ' . $konsum[1];
                    $model2->harga_satuan = $konsum2[3];
                    $model2->id_rapat = $id;
                    $model2->sumber_dana = $anggaran;
                    $model2->save();
                }
            }
        }
        foreach ($file_absensi as $file_absen) {
            $file_mime_type = [$file_absen->type];
            $file_extension = ['.' . $file_absen->extension];
            $field = ["jadwal_rapat_id" => $id];
            Yii::$app->saveFile->saveFile($file_absen, $file_mime_type, $file_extension, $field,  'Berkas Absensi', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
        }

        foreach ($file_video as $file_video_) {
            $file_mime_type = [$file_video_->type];
            $file_extension = ['.' . $file_video_->extension];
            $field = ["jadwal_rapat_id" => $id];
            Yii::$app->saveFile->saveFile($file_video_, $file_mime_type, $file_extension, $field,  'File Video Rapat', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
        }

        foreach ($file_notulensi as $file_notulensi_) {
            $file_mime_type = [$file_notulensi_->type];
            $file_extension = ['.' . $file_notulensi_->extension];
            $field = ["jadwal_rapat_id" => $id];
            Yii::$app->saveFile->saveFile($file_notulensi_, $file_mime_type, $file_extension, $field,  'Berkas Notulensi', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
        }

        foreach ($file_rapat as $file_rapat_) {
            $file_mime_type = [$file_rapat_->type];
            $file_extension = ['.' . $file_rapat_->extension];
            $field = ["jadwal_rapat_id" => $id];
            Yii::$app->saveFile->saveFile($file_rapat_, $file_mime_type, $file_extension, $field,  'Deskripsi Hasil Rapat', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
        }

        return $this->asJson([
            'status' => 200,
            'message' => 'Berhasil Menyimpan File',

        ]);
    }



    public function actionDeleteFile()
    {
        $id = $this->request->post('id');
        $model = JadwalRapatFile::findOne(['id' => $id]);
        if (Yii::$app->FileAgenda->has(Yii::$app->manajemen->getNamaSKPD() . '/' . $model->nama_file)) {
            if (Yii::$app->FileAgenda->delete(Yii::$app->manajemen->getNamaSKPD() . '/' . $model->nama_file)) {
                if ($model->delete()) {
                    return $this->asJson([
                        'status' => 200,
                        'message' => 'Berhasil Menghapus File'
                    ]);
                } else {
                    return $this->asJson([
                        'status' => 400,
                        'message' => 'Gagal Menghapus File'
                    ]);
                }
            };
        }
    }
    public function actionGetRapat()
    {
        $hasil = [];
        $agenda = JadwalRapat::find()->where(['status' => 1])->orWhere(['status' => 3])->orWhere(['status' => 4])->all();
        foreach ($agenda as $agendas) {
            $jam_mulai = date("H:i", $agendas->waktu_mulai);
            $jam_selesai = date("H:i", $agendas->waktu_selesai);
            $agendas->waktu_mulai = date("Y-m-d", $agendas->waktu_mulai);
            $agendas->waktu_selesai = date("Y-m-d", $agendas->waktu_selesai);
            $tempat = JadwalRapatTempat::findOne(['id' => $agendas->id_tempat]);
            $user = User::findOne(['id' => $agendas->created_by]);
            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
            $bidang = PegawaiBidang::findOne(['id' => $pegawai->id_bidang]);
            if ($bidang) {
                $nama_bidang = $bidang->nama_bidang;
            } else {
                $nama_bidang = '';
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
                'jumlah_peserta' => $agendas->jumlah_peserta,
                'status' => $agendas->status,
                'bidang' => $nama_bidang

            ];

            array_push($hasil, $temp);
        }


        $provider = new ArrayDataProvider([
            'allModels' => $hasil,
            'pagination' => false,
        ]);

        return $provider;
    }

    public function actionGetRuangan()
    {
        $model = JadwalRapatTempat::find()->all();
        $provider = new ArrayDataProvider([
            'allModels' => $model,
            'pagination' => false,
        ]);
        return $provider;
    }

    public function actionUpdate()
    {
        $id = $this->request->post('id');
        $nama_rapat = $this->request->post('nama_rapat');
        $ruang_rapat = $this->request->post('ruang_rapat');
        $tanggal = $this->request->post('tanggal');
        $waktu_mulai = $this->request->post('waktu_mulai');
        $waktu_selesai = $this->request->post('waktu_selesai');
        $jumlah_peserta = $this->request->post('jumlah_peserta');
        $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $ruang_rapat]);
        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => 300,
                'message' => 'Jadwal Ruang Rapat Sudah Ada'
            ]);
        }

        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 1])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 1])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => 300,
                'message' => 'Jadwal Ruang Rapat Sudah Ada'
            ]);
        }

        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 4])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($tanggal . ', ' . $waktu_mulai), strtotime($tanggal . ', ' . $waktu_selesai)])->andWhere(['status' => 4])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => 300,
                'message' => 'Jadwal Ruang Rapat Sudah Ada'
            ]);
        }
        $model = JadwalRapat::findOne(['id' => $id]);
        if ($model) {
            $model->attributes = [
                'nama_rapat' => $nama_rapat,
                'id_tempat' => $ruang_rapat ? $tempat->id : $model->id_tempat,
                'jumlah_peserta' => $jumlah_peserta,
                'waktu_mulai' => $waktu_mulai ? strtotime($tanggal . $waktu_mulai) : $model->waktu_mulai,
                'waktu_selesai' => $waktu_selesai ? strtotime($tanggal . $waktu_selesai) : $model->waktu_selesai,
                'status' => 1
            ];

            if ($model->save()) {
                $model2 = AgendaKegiatan::findOne(['id_jadwal' => $model->id]);
                $model2->nama_rapat = $model->nama_rapat;
                $model2->tgl_kegiatan = $model->waktu_mulai;
                $model2->save();
                return $this->asJson([
                    'status' => 200,
                    'message' => 'Berhasil Mengubah Jadwal',
                ]);
            } else {
                return $this->asJson([
                    'status' => 400,
                    'message' => 'Gagal Mengubah Jadwal',
                ]);
            }
        }
    }

    public function actionView()
    {
        $id = $this->request->post('id');
        $temp = [];
        $konsum = [];
        $konsum_ = 0;
        $model = JadwalRapat::findOne(['id' => $id]);
        $tempat = JadwalRapatTempat::findOne(['id' => $model->id_tempat]);
        $konsumsi = JadwalRapatKonsumsi::findAll(['id_rapat' => $model->id]);
        $file = JadwalRapatFile::findAll(['jadwal_rapat_id' => $model->id]);
        foreach ($file as $file) {
            if (Yii::$app->FileAgenda->has(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file)) {
                array_push($temp, [
                    'id' => $file->id,
                    'url_file' => Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file),
                    'nama_file' => $file->nama_file_asli,
                    'mime_type' => $file->mime_type,
                    'keterangan' => $file->keterangan
                ]);
            }
        }
        foreach ($konsumsi as $konsumsi) {
            $harga = $konsumsi->harga_satuan * $model->jumlah_peserta;
            $konsum_ += $harga;
            array_push($konsum, [
                'id' => $konsumsi->id,
                'nama_makanan' => $konsumsi->nama_makanan,
                'harga_satuan' => $konsumsi->harga_satuan,
                'sumber_dana' => $konsumsi->sumber_dana,
            ]);
        }

        return $this->asJson([
            'id' => $model->id,
            'nama_rapat' => $model->nama_rapat,
            'tempat' => $tempat->nama_tempat,
            'jumlah_peserta' => $model->jumlah_peserta,
            'status' => $model->status,
            'file' => $temp,
            'total' => $konsum_,
            'konsumsi' => $konsum,
            'waktu_mulai' => date("Y-m-d", $model->waktu_mulai),
            'waktu_selesai' => date("Y-m-d", $model->waktu_selesai),
            'jam_mulai' => date("H:i", $model->waktu_mulai),
            'jam_selesai' => date("H:i", $model->waktu_selesai),
        ]);
    }

    public function actionGetData()
    {
        $id = $this->request->post('id');
        $model = JadwalRapat::findOne(['id' => $id]);
        $jam_mulai = date("H:i", $model->waktu_mulai);
        $jam_selesai = date("H:i", $model->waktu_selesai);
        $tempat = JadwalRapatTempat::findOne(['id' => $model->id_tempat]);
        $model->waktu_mulai = date("Y-m-d", $model->waktu_mulai);
        $model->waktu_selesai = date("Y-m-d", $model->waktu_selesai);
        return $this->asJson([
            'allModels' => $model,
            'jam_selesai' => $jam_selesai,
            'jam_mulai' => $jam_mulai,
            'tempat' => $tempat->nama_tempat
        ]);
    }

    public function actionGetBidang()
    {
        $model = PegawaiBidang::find()->all();
        $provider = new ArrayDataProvider([
            'allModels' => $model,
            'pagination' => false,
        ]);
        return $provider;
    }
}
