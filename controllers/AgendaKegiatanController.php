<?php

namespace app\controllers;

use yii\web\UploadedFile;
use app\models\AgendaDisposisi;
use app\models\AgendaFile;
use Yii;
use app\models\DataSubUnit;
use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatKonsumsi;
use app\models\JadwalRapatTempat;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\DynamicModel;

use app\models\AgendaKegiatan;
use app\models\AgendaKegiatanSearch;



/**
 * AgendaKegiatanController implements the CRUD actions for AgendaKegiatan model.
 */
class AgendaKegiatanController extends Controller
{
    /**
     * @inheritDoc
     */ 
    public function behaviors()
    {
        return [
            // Access Control - Cek login & permission
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // '@' = hanya user yang sudah login
                    ],
                ],
            ],
            // Verb Filter - Cek HTTP method
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                    'bulkdelete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all AgendaKegiatan models.
     * @return mixed
     */
    public function actionIndex()
    {
        $model_search = new \yii\base\DynamicModel(['tanggal']);
        $model_search->addRule(['tanggal'], 'required');
        $role = Yii::$app->manajemen->getPenugasan();
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $searchModel = new AgendaKegiatanSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['agenda_kegiatan.id_sub_unit' => $sub_unit]);
        $dataProvider->sort->defaultOrder = ['created_at' => SORT_DESC];
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'role' => $role,
            'sub_unit' => $sub_unit,
            'model_search' => $model_search
        ]);
    }


    /**
     * Displays a single AgendaKegiatan model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Agenda Kegiatan #" . $id,
                'content' => $this->renderAjax('view', [
                    'model' => $this->findModel($id),
                ]),
                'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                    Html::a(Yii::t('yii2-ajaxcrud', 'Update'), ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
            ];
        } else {
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }

    /**
     * Creates a new AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCheckTime()
    {
        $waktu_mulai = $this->request->post('waktu_mulai');
        $waktu_selesai = $this->request->post('waktu_selesai');
        $tempat = $this->request->post('tempat');
        $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat]);

        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => true
            ]);
        } else {
            return $this->asJson([
                'status' => false
            ]);
        }
    }

    public function actionUbah($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $model2 = new JadwalRapat();
        $model_catatan = new \yii\base\DynamicModel(['catatan']);
        $model_catatan->addRule(['catatan'], 'safe');
        $tempat_rapat = new JadwalRapatTempat();

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => 'Gunakan Ruang Rapat',
                    'content' => $this->renderAjax('change', [
                        'model' => $model,
                        'model2' => $model2,
                        'tempat_rapat' => $tempat_rapat,
                        'model_catatan' => $model_catatan,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model2->load($request->post()) && $tempat_rapat->load($request->post())) {
                $model2->nama_rapat = $model->nama_rapat;
                $model2->waktu_mulai = strtotime($model2->waktu_mulai);
                $model2->waktu_selesai = strtotime($model2->waktu_selesai);
                $model2->id_sub_unit = $sub_unit;
                $model2->id_kegiatan = $model->id;
                $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat_rapat->nama_tempat]);
                $model2->id_tempat = $tempat->id;
                if ($model2->save()) {
                    $rapat_id = $model2->id;
                }
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Tersimpan",
                    'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => 'Gunakan Ruang Rapat',
                    'content' => $this->renderAjax('change', [
                        'model' => $model,
                        'model2' => $model2,
                        'model_catatan' => $model_catatan,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            }
        } else {
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('change', [
                    'model' => $model,
                ]);
            }
        }
    }

public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new AgendaKegiatan();
        $sub_unit = Yii::$app->manajemen->getIDSKPD();

        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');

        $file_agenda = new AgendaFile();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Tambah Agenda Kegiatan",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda,
                        'sub_unit' => $sub_unit,
                    ]),
                    'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                        Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }

            if ($model->load($request->post()) && $model2->load($request->post())) {

                // Simpan data ruang rapat untuk dipertahankan jika validasi gagal
                $ruangRapat = $request->post('ruang_rapat');

                // Validasi dasar
                if (!$model->validate() || !$model2->validate()) {
                    return [
                        'title' => "Tambah Agenda Kegiatan",
                        'content' => $this->renderAjax('create', [
                            'model' => $model,
                            'model2' => $model2,
                            'file_agenda' => $file_agenda,
                            'sub_unit' => $sub_unit,
                        ]),
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                            Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => "submit"])
                    ];
                }

                // FIXED: Cek duplikasi no_surat dengan pengecualian spasi dan strip
                $noSurat = trim($model->no_surat);
                // Hanya validasi jika no_surat tidak kosong, bukan spasi saja, dan bukan hanya strip
                if ($noSurat !== '' && $noSurat !== '-' && !preg_match('/^[\s\-]*$/', $noSurat)) {
                    $exists = AgendaKegiatan::find()
                        ->where(['no_surat' => $noSurat])
                        ->exists();
                    
                    if ($exists) {
                        // FIXED: Tambahkan error ke model, bukan return langsung
                        // Ini memungkinkan form tetap menampilkan data yang sudah diisi
                        $model->addError('no_surat', 'Agenda rapat dengan No. Surat tersebut sudah dibuat.');
                        
                        return [
                            'title' => "Tambah Agenda Kegiatan",
                            'content' => $this->renderAjax('create', [
                                'model' => $model,
                                'model2' => $model2,
                                'file_agenda' => $file_agenda,
                                'sub_unit' => $sub_unit,
                            ]),
                            'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                                Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => "submit"])
                        ];
                    }
                }

                $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);
                $model->id_sub_unit = $sub_unit;

                if ($model->save()) {
                    $agenda_id = $model->id;

                    // === SIMPAN RUANG RAPAT (JIKA ADA) ===
                    if ($ruangRapat && !empty($ruangRapat['id_tempat']) && !empty($ruangRapat['waktu_mulai']) && !empty($ruangRapat['waktu_selesai'])) {
                        $jadwalRapat = new JadwalRapat();
                        $jadwalRapat->id_kegiatan = $agenda_id;
                        $jadwalRapat->nama_rapat = $model->nama_rapat;
                        $jadwalRapat->id_tempat = (int)$ruangRapat['id_tempat'];
                        $jadwalRapat->waktu_mulai = strtotime($ruangRapat['waktu_mulai']);
                        $jadwalRapat->waktu_selesai = strtotime($ruangRapat['waktu_selesai']);
                        $jadwalRapat->jumlah_peserta = isset($ruangRapat['jumlah_peserta']) ? (int)$ruangRapat['jumlah_peserta'] : null;
                        $jadwalRapat->id_sub_unit = $sub_unit;
                        $jadwalRapat->created_by = Yii::$app->user->id ?? 1;
                        $jadwalRapat->created_at = time();
                        $jadwalRapat->updated_at = time();
                        $jadwalRapat->save();
                    }

                    // Simpan disposisi
                    if ($model2->disposisi) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }

                    // Upload file
                    $file = UploadedFile::getInstance($file_agenda, 'nama_file_asli');
                    if ($file) {
                        $file_mime_type = [$file->type];
                        $file_extension = ['.' . $file->extension];
                        $field = ["id_kegiatan" => $agenda_id];

                        Yii::$app->saveFile->saveFiles(
                            $file,
                            $file_mime_type,
                            $file_extension,
                            $field,
                            ['file' => 'berkas_agenda'],
                            'AgendaFile',
                            'FileAgenda',
                            Yii::$app->manajemen->getNamaSKPD() . '/'
                        );
                    }
                }

                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Tambah Agenda Kegiatan",
                    'content' => '<span class="text-success">Agenda Berhasil Disimpan</span>',
                    'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
                ];
            }
        }

        // NON AJAX fallback
        return $this->render('create', [
            'model' => $model,
            'model2' => $model2,
            'file_agenda' => $file_agenda,
            'sub_unit' => $sub_unit,
        ]);
    }

    /**
     * FIXED actionUpdate() - Handle jumlah_peserta + preserve data saat validasi gagal
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $sub_unit = Yii::$app->manajemen->getIDSKPD();

        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');

        $model2->tgl_kegiatan = date('d-m-Y H:i', $model->tgl_kegiatan);
        $model_disposisi = AgendaDisposisi::find()->where(['id_agenda' => $model->id])->asArray()->all();
        $model2->disposisi = ArrayHelper::getColumn($model_disposisi, 'id_disposisi');

        $file_agenda = AgendaFile::findOne(['id_kegiatan' => $model->id]);
        if (!$file_agenda) {
            $file_agenda = new AgendaFile();
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Ubah Agenda Kegiatan",
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda,
                        'sub_unit' => $sub_unit,
                    ]),
                    'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                        Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }

            if ($model->load($request->post()) && $model2->load($request->post())) {

                // Simpan data ruang rapat untuk dipertahankan jika validasi gagal
                $ruangRapat = $request->post('ruang_rapat');

                if (!$model->validate() || !$model2->validate()) {
                    return [
                        'title' => "Ubah Agenda Kegiatan",
                        'content' => $this->renderAjax('update', [
                            'model' => $model,
                            'model2' => $model2,
                            'file_agenda' => $file_agenda,
                            'sub_unit' => $sub_unit,
                        ]),
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                            Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => "submit"])
                    ];
                }

                // FIXED: Cek duplikasi no_surat untuk UPDATE (exclude current record)
                $noSurat = trim($model->no_surat);
                if ($noSurat !== '' && $noSurat !== '-' && !preg_match('/^[\s\-]*$/', $noSurat)) {
                    $exists = AgendaKegiatan::find()
                        ->where(['no_surat' => $noSurat])
                        ->andWhere(['!=', 'id', $model->id]) // Exclude current record
                        ->exists();
                    
                    if ($exists) {
                        $model->addError('no_surat', 'Agenda rapat dengan No. Surat tersebut sudah dibuat.');
                        
                        return [
                            'title' => "Ubah Agenda Kegiatan",
                            'content' => $this->renderAjax('update', [
                                'model' => $model,
                                'model2' => $model2,
                                'file_agenda' => $file_agenda,
                                'sub_unit' => $sub_unit,
                            ]),
                            'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                                Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => "submit"])
                        ];
                    }
                }

                $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);

                if ($model->validate() && $model->save()) {
                    $agenda_id = $model->id;

                    // === UPDATE RUANG RAPAT (JIKA ADA) - FIXED ===
                    if ($ruangRapat && !empty($ruangRapat['id_tempat'])) {
                        // Cek apakah sudah ada jadwal rapat untuk agenda ini
                        $jadwalRapat = JadwalRapat::findOne(['id_kegiatan' => $agenda_id]);
                        
                        if (!$jadwalRapat) {
                            // Buat baru jika belum ada
                            $jadwalRapat = new JadwalRapat();
                            $jadwalRapat->id_kegiatan = $agenda_id;
                            $jadwalRapat->id_sub_unit = $sub_unit;
                            $jadwalRapat->created_by = Yii::$app->user->id ?? 1;
                            $jadwalRapat->created_at = time();
                        }
                        
                        // Update data
                        $jadwalRapat->nama_rapat = $model->nama_rapat;
                        $jadwalRapat->id_tempat = (int)$ruangRapat['id_tempat'];
                        $jadwalRapat->waktu_mulai = strtotime($ruangRapat['waktu_mulai']);
                        $jadwalRapat->waktu_selesai = strtotime($ruangRapat['waktu_selesai']);
                        
                        // FIX: Gunakan isset() untuk cek apakah key ada
                        $jadwalRapat->jumlah_peserta = isset($ruangRapat['jumlah_peserta']) ? (int)$ruangRapat['jumlah_peserta'] : null;
                        
                        $jadwalRapat->updated_by = Yii::$app->user->id ?? 1;
                        $jadwalRapat->updated_at = time();
                        $jadwalRapat->save();
                    }

                    // Update disposisi
                    AgendaDisposisi::deleteAll(['id_agenda' => $agenda_id]);
                    if (is_array($model2->disposisi)) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }

                    // Upload file
                    $file = UploadedFile::getInstance($file_agenda, 'nama_file_asli');
                    if ($file) {
                        $file_mime_type = [$file->type];
                        $file_extension = ['.' . $file->extension];
                        $field = ["id_kegiatan" => $agenda_id];

                        Yii::$app->saveFile->saveFiles(
                            $file,
                            $file_mime_type,
                            $file_extension,
                            $field,
                            ['file' => 'berkas_agenda'],
                            'AgendaFile',
                            'FileAgenda',
                            Yii::$app->manajemen->getNamaSKPD() . '/'
                        );
                    }
                }

                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Ubah Agenda Kegiatan",
                    'content' => '<span class="text-success">Perubahan berhasil disimpan</span>',
                    'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
                ];
            }
        }

        // NON AJAX fallback
        if ($model->load($request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'model2' => $model2,
            'file_agenda' => $file_agenda,
            'sub_unit' => $sub_unit,
        ]);
    }


    /**
     * Delete an existing AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $file = AgendaFile::find()->where(['id_kegiatan' => $id])->all();
        if ($file) {
            foreach ($file as $file) {
                Yii::$app->FileAgenda->delete(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file);
            }
        }
        AgendaDisposisi::deleteAll(['id_agenda' => $id]);
        AgendaFile::deleteAll(['id_kegiatan' => $id]);

        $this->findModel($id)->delete();


        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'title' => "Data",
                'content' => 'Data Berhasil Dihapus <i class="fa fa-check text-success"></i>',
                'forceReload' => '#crud-datatable-pjax'
            ];
        } else {
            /*
            *   Process for non-ajax request
            */
            return $this->redirect(['index']);
        }
    }

    /**
     * Delete multiple existing AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionBulkdelete()
    {
        $request = Yii::$app->request;
        $pks = explode(',', $request->post('pks')); // Array or selected records primary keys
        foreach ($pks as $pk) {
            $model = $this->findModel($pk);
            $model->delete();
        }

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax'];
        } else {
            /*
            *   Process for non-ajax request
            */
            return $this->redirect(['index']);
        }
    }

    /**
     * Finds the AgendaKegiatan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AgendaKegiatan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AgendaKegiatan::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionHapusBerkasAjax()
    {
        if (isset($_POST['key'])) {
            $id = $_POST['key'];
            if ($id != null) {
                $file = AgendaFile::findOne(['id' => $id]);
                if ($file) {
                    Yii::$app->FileAgenda->delete(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file);
                    $file->delete();
                }
                return Json::encode(['message' => 'Berkas berhasil dihapus.']);
            }
        }
    }

    public function actionCetakAgenda()
    {
        $tanggal = $this->request->post("DynamicModel");
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $time = strtotime($tanggal['tanggal']);
        $day = date('Y-m-d', $time);
        $tanggals = $this->ChangeTanggal(date('Y-m-d', $time));
        $day_end = $time + (3600 * 24) - 1;
        $data_agenda = AgendaKegiatan::find()->where(['id_sub_unit' => $sub_unit])->andWhere(['between', 'tgl_kegiatan', $time, $day_end])->orderBy(['tgl_kegiatan' => SORT_ASC])->all();
        $nama_file = 'Agenda Kegiatan Tanggal ' . $tanggals;

        $content = $this->renderPartial('cetak-agenda', [
            'data_agenda' => $data_agenda,
            'tanggal' => $tanggals
        ]);

        // return $content;
        return Yii::$app->print->cetak_pdf($content, 'Folio', 'L', 1, $nama_file, null, false, true, true, true, true, true);
    }

    protected function ChangeTanggal($tanggal)
    {
        $bulan = array(
            1 =>   'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );

        $hari = array(
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        );

        $pecahkan = explode('-', $tanggal);

        return  $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }

    /**
     * Upload Bahan Kegiatan - KETERANGAN WAJIB (Fixed Validation)
     */
    public function actionUploadBahan($id)
    {
        $request = Yii::$app->request;
        $model = AgendaKegiatan::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException("Data kegiatan tidak ditemukan.");
        }

        // Akses hanya untuk role tertentu
        $role = Yii::$app->manajemen->getPenugasan();
        if (!in_array($role, ['subbag_umum', 'agenda_rapat'])) {
            throw new ForbiddenHttpException('Anda tidak memiliki akses untuk upload bahan.');
        }

        // Model untuk form - HANYA keterangan yang wajib
        $fileModel = new \yii\base\DynamicModel(['file', 'keterangan']);
        $fileModel->addRule(['keterangan'], 'required', ['message' => 'Keterangan wajib diisi']) // WAJIB!
                ->addRule(['keterangan'], 'string', ['max' => 255]);

        if ($request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            // TAMPILKAN FORM (GET)
            if ($request->isGet) {
                return [
                    'title' => 'Upload Bahan Kegiatan',
                    'size'  => 'modal-lg',
                    'content' => $this->renderAjax('upload-bahan', [
                        'model' => $model,
                        'fileModel' => $fileModel,
                    ]),
                    'footer' =>
                        Html::button('Tutup', [
                            'class' => 'btn btn-secondary',
                            'data-dismiss' => 'modal'
                        ]) .
                        Html::button('Upload', [
                            'class' => 'btn btn-success',
                            'type' => 'submit',
                            'form' => 'upload-bahan-form'
                        ])
                ];
            }

            // PROSES UPLOAD (POST)
            if ($request->isPost) {
                $fileModel->load($request->post());
                $uploadedFile = \yii\web\UploadedFile::getInstance($fileModel, 'file');

                // Validasi manual
                if (!$uploadedFile) {
                    return [
                        'title' => 'Peringatan',
                        'content' => '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> File harus dipilih.</div>',
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal'])
                    ];
                }

                // Validasi keterangan
                if (!$fileModel->validate()) {
                    return [
                        'title' => 'Validasi Gagal',
                        'content' => '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> ' . 
                                    implode('<br>', $fileModel->getFirstErrors()) . 
                                    '</div>',
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal'])
                    ];
                }

                // Validasi extension & size
                if (!in_array(strtolower($uploadedFile->extension), ['pdf'])) {
                    return [
                        'title' => 'Format File Salah',
                        'content' => '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Hanya file PDF yang diperbolehkan.</div>',
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal'])
                    ];
                }

                if ($uploadedFile->size > 10 * 1024 * 1024) {
                    return [
                        'title' => 'File Terlalu Besar',
                        'content' => '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Ukuran file maksimal 10 MB.</div>',
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal'])
                    ];
                }

                try {
                    // ALLOWED TYPES untuk PDF only
                    $allowedMimes = ['application/pdf'];
                    $allowedExts = ['.pdf'];

                    $saved = Yii::$app->saveFile->saveFile(
                        $uploadedFile,
                        $allowedMimes,
                        $allowedExts,
                        ['id_kegiatan' => $model->id],
                        $fileModel->keterangan, // Keterangan WAJIB dari form
                        'AgendaBahanKegiatan',
                        'FileAgenda',
                        Yii::$app->manajemen->getNamaSKPD() . '/bahan/'
                    );

                    if (!$saved) {
                        return [
                            'title' => 'Gagal',
                            'content' => '<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Gagal menyimpan file. Pastikan file adalah PDF yang valid.</div>',
                            'footer' => Html::button('Tutup', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal'])
                        ];
                    }

                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => 'Berhasil',
                        'content' => '<div class="alert alert-success"><i class="fas fa-check-circle"></i> File bahan kegiatan berhasil diupload.</div>',
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal'])
                    ];

                } catch (\Exception $e) {
                    Yii::error('Upload bahan error: ' . $e->getMessage(), __METHOD__);
                    
                    return [
                        'title' => 'Error',
                        'content' => '<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Terjadi kesalahan: ' . Html::encode($e->getMessage()) . '</div>',
                        'footer' => Html::button('Tutup', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal'])
                    ];
                }
            }
        }

        // fallback non-AJAX
        return $this->render('upload-bahan', [
            'model' => $model,
            'fileModel' => $fileModel,
        ]);
    }

    public function actionHapusBahan($id)
    {
        $request = Yii::$app->request;
        
        // Cek role/permission
        $role = Yii::$app->manajemen->getPenugasan();
        if ($role !== 'subbag_umum' && $role !== 'agenda_rapat') {
            if ($request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return [
                    'title' => 'Akses Ditolak',
                    'content' => '<div class="alert alert-danger">Anda tidak memiliki akses untuk menghapus file ini.</div>',
                    'footer' => Html::button('Tutup', [
                        'class' => 'btn btn-secondary',
                        'data-dismiss' => 'modal'
                    ])
                ];
            }
            throw new \yii\web\ForbiddenHttpException('Anda tidak memiliki akses untuk menghapus file ini.');
        }
        
        // Find file
        $file = \app\models\AgendaBahanKegiatan::findOne($id);
        
        if ($file === null) {
            if ($request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return [
                    'title' => 'File Tidak Ditemukan',
                    'content' => '<div class="alert alert-warning">File tidak ditemukan atau sudah dihapus.</div>',
                    'footer' => Html::button('Tutup', [
                        'class' => 'btn btn-secondary',
                        'data-dismiss' => 'modal'
                    ])
                ];
            }
            throw new \yii\web\NotFoundHttpException('File tidak ditemukan.');
        }
        
        // Simpan info untuk response
        $fileName = $file->nama_file_asli;
        $agendaId = $file->id_kegiatan;
        
        try {
            // Hapus file fisik dari storage menggunakan FileAgenda component
            $filePath = Yii::$app->manajemen->getNamaSKPD() . '/bahan/' . $file->nama_file;
            
            // Cek apakah file ada di storage
            try {
                Yii::$app->FileAgenda->delete($filePath);
            } catch (\Exception $e) {
                // Log error tapi tetap lanjut hapus dari database
                Yii::error("Gagal hapus file fisik: " . $e->getMessage(), __METHOD__);
            }
            
            // Hapus record dari database
            $file->delete();
            
            if ($request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return [
                    'forceClose' => true,
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => 'Berhasil',
                    'content' => '<div class="alert alert-success">' .
                                '<i class="fas fa-check-circle"></i> File <strong>' . Html::encode($fileName) . '</strong> berhasil dihapus.' .
                                '</div>',
                    'footer' => Html::button('Tutup', [
                        'class' => 'btn btn-secondary',
                        'data-dismiss' => 'modal'
                    ])
                ];
            }
            
            Yii::$app->session->setFlash('success', 'File berhasil dihapus.');
            return $this->redirect(['index']);
            
        } catch (\Exception $e) {
            Yii::error("Error hapus bahan kegiatan: " . $e->getMessage(), __METHOD__);
            
            if ($request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return [
                    'title' => 'Gagal Menghapus',
                    'content' => '<div class="alert alert-danger">' .
                                '<strong>Terjadi kesalahan:</strong><br>' . 
                                Html::encode($e->getMessage()) .
                                '</div>',
                    'footer' => Html::button('Tutup', [
                        'class' => 'btn btn-secondary',
                        'data-dismiss' => 'modal'
                    ])
                ];
            }
            
            Yii::$app->session->setFlash('error', 'Gagal menghapus file: ' . $e->getMessage());
            return $this->redirect(['index']);
        }
    }

    /**
     * Upload Dokumentasi Inline - FINAL FIX
     */
    public function actionUploadDokumentasiInline()
    {
        $request = Yii::$app->request;
        $role = Yii::$app->manajemen->getPenugasan();

        if (!in_array($role, ['subbag_umum', 'agenda_rapat'])) {
            Yii::$app->session->setFlash('error', 'Tidak punya akses.');
            return $this->redirect(['index']);
        }

        if (!$request->isPost) {
            return $this->redirect(['index']);
        }

        $id_kegiatan = $request->post('id_kegiatan');
        $kategori = $request->post('kategori');
        $file = \yii\web\UploadedFile::getInstanceByName('file');

        if (!$file) {
            Yii::$app->session->setFlash('error', 'File belum dipilih.');
            return $this->redirect(['index']);
        }

        if (!in_array($kategori, ['Absensi', 'Foto/Video', 'Notulensi'])) {
            Yii::$app->session->setFlash('error', 'Kategori tidak valid.');
            return $this->redirect(['index']);
        }

        try {
            // Ambil nama folder kategori
            $folder = strtolower(str_replace(['/', ' '], ['-', ''], $kategori));

            // Generate nama file
            $ext = '.' . strtolower($file->extension);
            $hash = hash('sha256', uniqid() . $file->name . microtime(true));
            $namaFile = $hash . $ext;

            // Simpan DB
            $dok = new \app\models\AgendaDokumentasiKegiatan();
            $dok->id_kegiatan = $id_kegiatan;
            $dok->nama_file = $namaFile;
            $dok->nama_file_asli = $file->name;
            $dok->mime_type = $file->type;
            $dok->kategori = $kategori;
            $dok->created_by = Yii::$app->user->id ?? 1;
            $dok->created_at = time();
            $dok->updated_at = time();
            $dok->save(false);

            // Path upload local
            $path = Yii::$app->manajemen->getNamaSKPD() . "/dokumentasi/{$folder}/" . $namaFile;

            // Pindahkan filenya
            $uploaded = Yii::$app->FileAgenda->saveFileLocal($file->tempName, $path);

            if (!$uploaded) {
                $dok->delete();
                throw new \Exception("Gagal menyimpan file");
            }

            Yii::$app->session->setFlash('success', "File {$kategori} berhasil diupload!");
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', 'Gagal: ' . $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    /**
     * Hapus Dokumentasi Inline
     */
    public function actionHapusDokumentasiInline()
    {
        $request = Yii::$app->request;
        $role = Yii::$app->manajemen->getPenugasan();

        if (!in_array($role, ['subbag_umum', 'agenda_rapat'])) {
            Yii::$app->session->setFlash('error', 'Tidak punya akses.');
            return $this->redirect(['index']);
        }

        if (!$request->isPost) {
            return $this->redirect(['index']);
        }

        $id = $request->post('id');
        $file = \app\models\AgendaDokumentasiKegiatan::findOne($id);

        if (!$file) {
            Yii::$app->session->setFlash('error', 'File tidak ditemukan.');
            return $this->redirect(['index']);
        }

        try {
            // Hapus file dari MinIO menggunakan method delete()
            $path = Yii::$app->manajemen->getNamaSKPD() . "/dokumentasi/" . $file->nama_file;
            Yii::$app->FileAgenda->delete($path);
            
        } catch (\Exception $e) {
            Yii::warning("Storage delete warning: " . $e->getMessage(), __METHOD__);
        }

        // Hapus record DB
        $file->delete();

        Yii::$app->session->setFlash('success', 'File berhasil dihapus.');
        return $this->redirect(['index']);
    }

    /**
     * Action: Modal Pemilihan Ruang Rapat (dengan calendar seperti dashboard)
     * Dipanggil via AJAX dari form agenda kegiatan
     */
    public function actionPilihRuangRapat()
    {
        $this->layout = false; // Render tanpa layout
        
        $request = Yii::$app->request;
        $namaRapat = $request->get('nama_rapat', '');
        $tglKegiatan = $request->get('tgl_kegiatan', '');
        
        // Load semua data jadwal rapat untuk masing-masing ruang
        $tempat1 = JadwalRapatTempat::findOne(1); // Ruang Rapat 1
        $tempat2 = JadwalRapatTempat::findOne(2); // Ruang Rapat 2
        $tempat3 = JadwalRapatTempat::findOne(3); // Ruang Rapat 3
        
        // Get events untuk masing-masing ruang (semua jadwal rapat)
        $events1 = $this->getEventsForCalendar(1);
        $events2 = $this->getEventsForCalendar(2);
        $events3 = $this->getEventsForCalendar(3);
        
        // PENTING: Register library sesuai struktur folder Anda
        // Coba cek apakah file ini ada:
        // - web/js/fullcalendar/dist/index.global.js
        // - web/js/fullcalendar/index.global.js
        
        // Opsi 1: Jika ada di folder dist/
        Yii::$app->view->registerJsFile('@web/js/fullcalendar/dist/index.global.js', [
            'depends' => [\yii\web\JqueryAsset::class],
            'position' => \yii\web\View::POS_HEAD
        ]);
        
        // Locale Indonesia (cek path yang benar)
        Yii::$app->view->registerJsFile('@web/js/fullcalendar/packages/core/locales/id.global.js', [
            'depends' => [\yii\web\JqueryAsset::class],
            'position' => \yii\web\View::POS_HEAD
        ]);
        
        // Moment.js
        Yii::$app->view->registerJsFile('@web/js/moment.js', [
            'depends' => [\yii\web\JqueryAsset::class],
            'position' => \yii\web\View::POS_HEAD
        ]);
        
        return $this->render('_modal_pilih_ruang', [
            'namaRapat' => $namaRapat,
            'tglKegiatan' => $tglKegiatan,
            'tempat1' => $tempat1,
            'tempat2' => $tempat2,
            'tempat3' => $tempat3,
            'events1' => $events1,
            'events2' => $events2,
            'events3' => $events3,
        ]);
    }

    /**
     * Helper: Get events untuk FullCalendar (tanpa status, semua jadwal ditampilkan)
     */
    private function getEventsForCalendar($id_tempat)
    {
        $jadwal = JadwalRapat::find()
            ->where(['id_tempat' => $id_tempat])
            ->all();
        
        $events = [];
        foreach ($jadwal as $item) {
            $events[] = [
                'title' => $item->nama_rapat,
                'start' => date('Y-m-d\TH:i:s', $item->waktu_mulai),
                'end' => date('Y-m-d\TH:i:s', $item->waktu_selesai),
                'color' => '#dc3545', // Merah untuk semua (terisi)
                'allDay' => false,
            ];
        }
        
        return \yii\helpers\Json::encode($events);
    }


    public function actionSimpanRuangRapat()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $req = Yii::$app->request;

        $id_kegiatan = $req->post('id_kegiatan');
        $id_tempat = $req->post('id_tempat');
        $waktu_mulai = strtotime($req->post('waktu_mulai'));
        $waktu_selesai = strtotime($req->post('waktu_selesai'));
        $jumlah_peserta = $req->post('jumlah_peserta');

        // Validasi input
        if (!$id_kegiatan || !$id_tempat || !$waktu_mulai || !$waktu_selesai) {
            return [
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ];
        }

        if ($waktu_mulai >= $waktu_selesai) {
            return [
                'status' => 'error',
                'message' => 'Waktu mulai harus lebih awal dari waktu selesai'
            ];
        }

        // CEK BENTROK - LOGIC YANG BENAR
        // Cek semua jadwal yang ada di tempat & waktu yang sama
        $bentrok = JadwalRapat::find()
            ->where(['id_tempat' => $id_tempat])
            ->andWhere([
                'and',
                ['<', 'waktu_mulai', $waktu_selesai],  // Rapat lama mulai sebelum rapat baru selesai
                ['>', 'waktu_selesai', $waktu_mulai]   // Rapat lama selesai setelah rapat baru mulai
            ])
            ->exists();

        if ($bentrok) {
            return [
                'status' => 'error',
                'message' => 'Waktu yang dipilih bentrok dengan jadwal rapat lain di ruangan ini'
            ];
        }

        // Ambil data agenda
        $agenda = AgendaKegiatan::findOne($id_kegiatan);
        if (!$agenda) {
            return [
                'status' => 'error',
                'message' => 'Data agenda tidak ditemukan'
            ];
        }

        // Cek apakah agenda ini sudah punya jadwal rapat
        $rapat = JadwalRapat::findOne(['id_kegiatan' => $id_kegiatan]);
        
        if (!$rapat) {
            // Buat baru
            $rapat = new JadwalRapat();
            $rapat->id_kegiatan = $id_kegiatan;
            $rapat->id_sub_unit = Yii::$app->manajemen->getIDSKPD();
            $rapat->created_by = Yii::$app->user->id ?? 1;
            $rapat->created_at = time();
        }

        // Update data
        $rapat->nama_rapat = $agenda->nama_rapat;
        $rapat->id_tempat = $id_tempat;
        $rapat->waktu_mulai = $waktu_mulai;
        $rapat->waktu_selesai = $waktu_selesai;
        $rapat->jumlah_peserta = $jumlah_peserta;
        $rapat->updated_by = Yii::$app->user->id ?? 1;
        $rapat->updated_at = time();

        if ($rapat->save()) {
            return [
                'status' => 'success',
                'message' => 'Ruang rapat berhasil disimpan',
                'data' => [
                    'id_rapat' => $rapat->id,
                    'nama_tempat' => $rapat->tempat->nama_tempat ?? '-'
                ]
            ];
        }

        return [
            'status' => 'error',
            'message' => 'Gagal menyimpan: ' . json_encode($rapat->errors)
        ];
    }

}