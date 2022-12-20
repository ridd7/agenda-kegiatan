<?php

namespace app\controllers;

use app\models\AgendaKegiatan;
use app\models\JadwalRapat;
use app\models\JadwalRapatSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\TodoList;
use app\models\User;
use app\models\Users;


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
        $searchModel = new JadwalRapatSearch();
        // $this->layout = 'main';
        $role = Yii::$app->manajemen->getPenugasan();
        $model = JadwalRapat::findAll(['id_tempat' => 1]);
        $model2 = JadwalRapat::findAll(['id_tempat' => 2]);
        $model3 = JadwalRapat::findAll(['id_tempat' => 3]);
        $hasil = [];

        foreach($model as $model_){
            $model_->waktu_mulai= date("Y-m-d H:i", $model_->waktu_mulai);
            $model_->waktu_selesai = date("Y-m-d H:i", $model_->waktu_selesai);
            $temp = [
                'title' => $model_->nama_rapat,
                'start' => $model_->waktu_mulai,
                'end' => $model_->waktu_selesai,
            ];

            array_push($hasil, $temp);

        }
        $hasil = json_encode($hasil);


        return $this->render('index-admin', [
            'role' => $role,
            'hasil' => $hasil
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
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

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
}
