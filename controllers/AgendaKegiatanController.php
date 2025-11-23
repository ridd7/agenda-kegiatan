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
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\web\ForbiddenHttpException;
use yii\base\DynamicModel;

use app\models\AgendaKegiatan;
use app\models\AgendaKegiatanSearch;



/**
 * AgendaKegiatanController implements the CRUD actions for AgendaKegiatan model.
 */
class AgendaKegiatanController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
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
                $model2->status = 1;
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

        // Dynamic model untuk tanggal & disposisi
        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');

        $file_agenda = new AgendaFile();

        if ($request->isAjax) {

            Yii::$app->response->format = Response::FORMAT_JSON;

            // ================= FORM AWAL (GET) =================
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

     if ($model->load($request->post()) && $model2->load($request->post()) && $file_agenda->load($request->post())) {

    // Jalankan validasi model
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

    // Cek duplikasi no_surat jika tidak kosong / bukan "-"
    $noSurat = trim($model->no_surat);
    if ($noSurat !== '' && $noSurat !== '-') {
        if (AgendaKegiatan::find()->where(['no_surat' => $noSurat])->exists()) {
            return [
                'title' => "Tambah Agenda Kegiatan",
                'content' => '<div class="alert alert-danger">Agenda rapat dengan No. Surat tersebut sudah dibuat.</div>' .
                    $this->renderAjax('create', [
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

    // Simpan tanggal & unit
    $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);
    $model->id_sub_unit = $sub_unit;

                if ($model->save()) {
                    $agenda_id = $model->id;

                    // Simpan disposisi jika ada
                    if ($model2->disposisi) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }

                    // Upload file jika ada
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

        // NON AJAX
        if ($model->load($request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $sub_unit = Yii::$app->manajemen->getIDSKPD();

        // Dynamic model untuk tgl_kegiatan & disposisi
        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');

        // Set nilai awal
        $model2->tgl_kegiatan = date('d-m-Y H:i', $model->tgl_kegiatan);
        $model_disposisi = AgendaDisposisi::find()->where(['id_agenda' => $model->id])->asArray()->all();
        $model2->disposisi = ArrayHelper::getColumn($model_disposisi, 'id_disposisi');

        // File
        $file_agenda = AgendaFile::findOne(['id_kegiatan' => $model->id]);
        if (!$file_agenda) {
            $file_agenda = new AgendaFile();
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // === LOAD FORM AWAL ===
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

            // === PROSES SIMPAN ===
            if ($model->load($request->post()) && $model2->load($request->post())) {

                // VALIDASI DUA MODEL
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

                // SIMPAN TANGGAL KE MODEL UTAMA
                $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);

                if ($model->validate() && $model->save()) {
                    $agenda_id = $model->id;

                    // UPDATE DISPOSISI
                    AgendaDisposisi::deleteAll(['id_agenda' => $agenda_id]);
                    if (is_array($model2->disposisi)) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }

                    // UPLOAD FILE JIKA ADA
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
 * Test apakah MinIO support response-content-disposition parameter
 */
public function actionTestInlineParam()
{
    $this->layout = false;
    
    echo "<html><head><meta charset='UTF-8'></head><body style='font-family: monospace; padding: 20px;'>";
    echo "<h2>🧪 Test Response Content Disposition</h2>";
    echo "<hr>";
    
    // Ambil 1 file bahan yang sudah ada
    $file = \app\models\AgendaBahanKegiatan::find()->one();
    
    if (!$file) {
        echo "<p style='color: red;'>❌ Tidak ada file bahan untuk test</p>";
        echo "</body></html>";
        return;
    }
    
    $path = Yii::$app->manajemen->getNamaSKPD() . '/bahan/' . $file->nama_file;
    
    echo "<p><strong>File Test:</strong> {$file->nama_file_asli}</p>";
    echo "<p><strong>Path:</strong> <code>{$path}</code></p>";
    echo "<hr>";
    
    // Get base URL
    $baseUrl = Yii::$app->FileAgenda->getPresignedUrl($path, 300);
    
    echo "<h3>Test 1: URL Normal (tanpa parameter)</h3>";
    echo "<p><a href='{$baseUrl}' target='_blank'>Klik untuk test</a></p>";
    echo "<p><small>{$baseUrl}</small></p>";
    echo "<hr>";
    
    // Test dengan parameter inline
    $urlInline = $baseUrl . '&response-content-disposition=' . urlencode('inline');
    
    echo "<h3>Test 2: URL dengan response-content-disposition=inline</h3>";
    echo "<p><a href='{$urlInline}' target='_blank'>Klik untuk test</a></p>";
    echo "<p><small>{$urlInline}</small></p>";
    
    echo "<hr>";
    echo "<h3>📋 Instruksi:</h3>";
    echo "<ol>";
    echo "<li>Klik link Test 1 - apakah auto-download atau bisa view?</li>";
    echo "<li>Klik link Test 2 - apakah ada perbedaan?</li>";
    echo "<li>Kalau Test 2 error XML, berarti MinIO tidak support parameter ini</li>";
    echo "</ol>";
    
    echo "</body></html>";
}


}