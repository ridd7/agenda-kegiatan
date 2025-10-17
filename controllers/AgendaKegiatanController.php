<?php

namespace app\controllers;

use yii\web\UploadedFile;
use app\models\AgendaDisposisi;
use app\models\AgendaFile;
use Yii;
use app\models\AgendaKegiatan;
use app\models\AgendaKegiatanSearch;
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
        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');
        $file_agenda = new AgendaFile();


        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Create New') . " Agenda Kegiatan",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda,
                        'sub_unit' => $sub_unit,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Create'), ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            } else if ($model->load($request->post()) && $model2->load($request->post()) && $file_agenda->load($request->post())) {
                $cek = AgendaKegiatan::find()
                    ->where(['no_surat' => $model->no_surat])
                    ->exists();

                if ($cek) {
                    return [
                        'title' => Yii::t('yii2-ajaxcrud', 'Create New') . " Agenda Kegiatan",
                        'content' => '<div class="alert alert-danger">Agenda rapat dengan No. Surat tersebut sudah dibuat.</div>' .
                            $this->renderAjax('create', [
                                'model' => $model,
                                'model2' => $model2,
                                'file_agenda' => $file_agenda,
                                'sub_unit' => $sub_unit,
                            ]),
                        'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), [
                            'class' => 'btn btn-default pull-left',
                            'data-dismiss' => "modal"
                        ]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), [
                            'class' => 'btn btn-primary',
                            'type' => "submit"
                        ]),
                    ];
                }
                $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);
                $model->id_sub_unit = $sub_unit;
                if ($model->save()) {
                    $agenda_id = $model->id;
                    if ($model2->disposisi) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }
                    if ($file_agenda) {
                        $file = UploadedFile::getInstance($file_agenda, 'nama_file_asli');
                        if (!empty($file))
                            if ($file) {
                                $file_mime_type = [$file->type];
                                $file_extension = ['.' . $file->extension];
                                $field = ["id_kegiatan" => $agenda_id];
                                Yii::$app->saveFile->saveFiles($file, $file_mime_type, $file_extension, $field, ['file' => 'berkas_agenda'], 'AgendaFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
                            }
                    }
                }
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => Yii::t('yii2-ajaxcrud', 'Create New') . " Agenda Kegiatan",
                    'content' => '<span class="text-success">' . Yii::t('yii2-ajaxcrud', 'Create') . ' AgendaKegiatan ' . Yii::t('yii2-ajaxcrud', 'Success') . '</span>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::a(Yii::t('yii2-ajaxcrud', 'Create More'), ['create'], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])

                ];
            } else {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Create New') . " Agenda Kegiatan",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda,
                        'sub_unit' => $sub_unit,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            }
        } else {
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }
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
        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');
        $model2->tgl_kegiatan = date('d-m-Y H:i', $model->tgl_kegiatan);
        $model_disposisi = AgendaDisposisi::find()->andWhere(['id_agenda' => $model->id])->asArray()->all();
        $model2->disposisi = ArrayHelper::getColumn($model_disposisi, 'id_disposisi');
        $file_agenda = AgendaFile::findOne(['id_kegiatan' => $model->id]);
        if (!$file_agenda) {
            $file_agenda = new AgendaFile();
        }

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " AgendaKegiatan #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda,
                        'sub_unit' => $sub_unit,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model2->load($request->post())) {
                $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);
                if ($model->save()) {
                    $agenda_id = $model->id;
                    AgendaDisposisi::deleteAll(['id_agenda' => $agenda_id]);
                    if (is_array($model2->disposisi)) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }
                }
                if ($file_agenda) {
                    $file = UploadedFile::getInstance($file_agenda, 'nama_file_asli');
                    if (!empty($file))

                        if ($file) {
                            $file_mime_type = [$file->type];
                            $file_extension = ['.' . $file->extension];
                            $field = ["id_kegiatan" => $agenda_id];
                            Yii::$app->saveFile->saveFiles($file, $file_mime_type, $file_extension, $field, ['file' => 'berkas_agenda'], 'AgendaFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
                        }
                }

                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Data",
                    'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " AgendaKegiatan #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda,
                        'sub_unit' => $sub_unit,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }
        } else {
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'model2' => $model2,
                    'file_agenda' => $file_agenda,
                    'sub_unit' => $sub_unit,
                ]);
            }
        }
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
}