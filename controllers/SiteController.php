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
     * FIXED: Format event yang benar untuk FullCalendar
     *
     * @return string
     */
    public function actionIndex()
    {
        $model = new JadwalRapat();
        $tempat_rapat = new JadwalRapatTempat();
        $role = Yii::$app->manajemen->getPenugasan();
        
        // Ambil semua jadwal rapat untuk setiap ruang
        $model1 = JadwalRapat::findAll(['id_tempat' => 1]);
        $model2 = JadwalRapat::findAll(['id_tempat' => 2]);
        $model3 = JadwalRapat::findAll(['id_tempat' => 3]);
        
        $hasil = [];
        $hasil2 = [];
        $hasil3 = [];

        // FIXED: Format waktu yang benar untuk FullCalendar (ISO 8601)
        // dan semua jadwal ditampilkan dengan warna MERAH (sudah terisi)
        foreach ($model1 as $item) {
            $hasil[] = [
                'title' => $item->nama_rapat,
                'start' => date("Y-m-d\TH:i:s", $item->waktu_mulai),
                'end' => date("Y-m-d\TH:i:s", $item->waktu_selesai),
                'color' => '#dc3545', // Merah - sudah terisi
                'textColor' => '#ffffff',
            ];
        }

        foreach ($model2 as $item) {
            $hasil2[] = [
                'title' => $item->nama_rapat,
                'start' => date("Y-m-d\TH:i:s", $item->waktu_mulai),
                'end' => date("Y-m-d\TH:i:s", $item->waktu_selesai),
                'color' => '#dc3545',
                'textColor' => '#ffffff',
            ];
        }

        foreach ($model3 as $item) {
            $hasil3[] = [
                'title' => $item->nama_rapat,
                'start' => date("Y-m-d\TH:i:s", $item->waktu_mulai),
                'end' => date("Y-m-d\TH:i:s", $item->waktu_selesai),
                'color' => '#dc3545',
                'textColor' => '#ffffff',
            ];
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
            return $this->redirect(['agenda-kegiatan/index']);
        }

        // Jika gagal login, tampilkan form lagi
        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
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

    public function actionDashboard()
{
    return $this->render('dashboard');
}

}