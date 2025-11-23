<?php

namespace app\controllers;

use app\models\AgendaKegiatan;
use app\models\JadwalRapat;
use app\models\JadwalRapatSearch;
use app\models\JadwalRapatTempat;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\TodoList;
use app\models\User;
use app\models\Users;
use yii\helpers\Html;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $model = new JadwalRapat();
        // $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $tempat_rapat = new JadwalRapatTempat();
        $role = Yii::$app->manajemen->getPenugasan();
        $model1 = JadwalRapat::findAll(['id_tempat' => 1]);
        $model2 = JadwalRapat::findAll(['id_tempat' => 2]);
        $model3 = JadwalRapat::findAll(['id_tempat' => 3]);
        $hasil = [];
        $hasil2 = [];
        $hasil3 = [];

        foreach ($model1 as $model_) {
            $model_->waktu_mulai = date("Y-m-d H:i", $model_->waktu_mulai);
            $model_->waktu_selesai = date("Y-m-d H:i", $model_->waktu_selesai);
            if ($model_->status == 1) {
                $temp1 = [
                    'title' => $model_->nama_rapat,
                    'start' => $model_->waktu_mulai,
                    'end' => $model_->waktu_selesai,
                    'color' => '#FFB100'

                ];
                array_push($hasil, $temp1);
            } else if ($model_->status == 3) {
                $temp3 = [
                    'title' => $model_->nama_rapat,
                    'start' => $model_->waktu_mulai,
                    'end' => $model_->waktu_selesai,
                    'color' => '#367E18'
                ];
                array_push($hasil, $temp3);
            } else if ($model_->status == 4) {
                $temp4 = [
                    'title' => $model_->nama_rapat,
                    'start' => $model_->waktu_mulai,
                    'end' => $model_->waktu_selesai,
                    'color' => '#0F3460'
                ];
                array_push($hasil, $temp4);
            }
        }

        foreach ($model2 as $model2_) {
            $model2_->waktu_mulai = date("Y-m-d H:i", $model2_->waktu_mulai);
            $model2_->waktu_selesai = date("Y-m-d H:i", $model2_->waktu_selesai);
            if ($model2_->status == 1) {
                $temp1 = [
                    'title' => $model2_->nama_rapat,
                    'start' => $model2_->waktu_mulai,
                    'end' => $model2_->waktu_selesai,
                    'color' => '#FFB100'

                ];
                array_push($hasil2, $temp1);
            } else if ($model2_->status == 3) {
                $temp3 = [
                    'title' => $model2_->nama_rapat,
                    'start' => $model2_->waktu_mulai,
                    'end' => $model2_->waktu_selesai,
                    'color' => '#367E18'
                ];
                array_push($hasil2, $temp3);
            } else if ($model2_->status == 4) {
                $temp4 = [
                    'title' => $model2_->nama_rapat,
                    'start' => $model2_->waktu_mulai,
                    'end' => $model2_->waktu_selesai,
                    'color' => '#0F3460'
                ];
                array_push($hasil2, $temp4);
            }
        }

        foreach ($model3 as $model3_) {
            $model3_->waktu_mulai = date("Y-m-d H:i", $model3_->waktu_mulai);
            $model3_->waktu_selesai = date("Y-m-d H:i", $model3_->waktu_selesai);
            if ($model3_->status == 1) {
                $temp1 = [
                    'title' => $model3_->nama_rapat,
                    'start' => $model3_->waktu_mulai,
                    'end' => $model3_->waktu_selesai,
                    'color' => '#FFB100'

                ];
                array_push($hasil3, $temp1);
            } else if ($model3_->status == 3) {
                $temp3 = [
                    'title' => $model3_->nama_rapat,
                    'start' => $model3_->waktu_mulai,
                    'end' => $model3_->waktu_selesai,
                    'color' => '#367E18'
                ];
                array_push($hasil3, $temp3);
            } else if ($model3_->status == 4) {
                $temp4 = [
                    'title' => $model3_->nama_rapat,
                    'start' => $model3_->waktu_mulai,
                    'end' => $model3_->waktu_selesai,
                    'color' => '#0F3460'
                ];
                array_push($hasil3, $temp4);
            }
        }
        $hasil = json_encode($hasil);
        $hasil2 = json_encode($hasil2);
        $hasil3 = json_encode($hasil3);

        if ($role == "agenda_rapat") {
            $render = "index";
        } else {
            $render = "index-admin";
        }


        return $this->render($render, [
            'role' => $role,
            'hasil' => $hasil,
            'hasil2' => $hasil2,
            'hasil3' => $hasil3,
            'model' => $model,
            'tempat_rapat' => $tempat_rapat,

        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        $this->layout = 'main-login';

        // Jika sudah login, langsung arahkan ke halaman sesuai role
        if (!Yii::$app->user->isGuest) {
            return $this->redirect($this->getRedirectByRole());
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            // Setelah berhasil login → arahkan sesuai role
            return $this->redirect($this->getRedirectByRole());
        }

        // Jika gagal login, tampilkan form lagi
        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Tentukan halaman redirect berdasarkan role user
     */
    protected function getRedirectByRole()
    {
        // Ambil role user dari komponen manajemen
        $role = Yii::$app->manajemen->getPenugasan();
        // Atau kalau kamu simpan di identity: $role = Yii::$app->user->identity->role;

        switch ($role) {
            case 'admin_bidang':
                return ['/hasil-rapat/index'];
            default:
                return ['/site/index']; // fallback kalau role tidak dikenali
        }
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        //return $this->goHome();
        return $this->redirect(['login']);
    }

    public function actionInsertRapat()
    {
        $model = new JadwalRapat();
        $waktu_mulai = strtotime($this->request->post('waktu_mulai'));
        $waktu_selesai = strtotime($this->request->post('waktu_selesai'));
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
        $model->attributes = [
            'nama_rapat' => $this->request->post('nama_rapat'),
            'jumlah_peserta' => $this->request->post('jumlah_peserta'),
            'waktu_mulai' => $waktu_mulai,
            'waktu_selesai' => $waktu_selesai,
            'status' => 1,
            'id_sub_unit' => $sub_unit,
            'id_tempat' => $this->request->post('nama_tempat'),
        ];
        if ($model->save()) {
            $model2 = new AgendaKegiatan();
            $model2->nama_rapat = $this->request->post('nama_rapat');
            $model2->tgl_kegiatan = $waktu_mulai;
            $model2->no_surat = "-";
            $model2->tempat = "Ruang Rapat Bappeda";
            $model2->asal_surat = "Bappeda Kota Medan";
            $model2->id_sub_unit = $sub_unit;
            $model2->id_jadwal = $model->id;
            $model2->save();
            return $this->asJson([
                'status' => true
            ]);
        } else {
            return $this->asJson([
                'status' => false
            ]);
        }
    }
}
