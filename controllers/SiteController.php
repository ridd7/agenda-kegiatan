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
        $datasekretaris = $searchModel->searchsekretaris($this->request->queryParams);
        $datadata = $searchModel->searchdata($this->request->queryParams);
        $datafisik = $searchModel->searchfisik($this->request->queryParams);
        $datasosbud = $searchModel->searchsosbud($this->request->queryParams);
        $dataekonomi = $searchModel->searchekonomi($this->request->queryParams);
        // $this->layout = 'main';
        $role = Yii::$app->manajemen->getPenugasan();
        $model_user = User::find()->count();
        $agenda = AgendaKegiatan::find()->count();
        $rapat = JadwalRapat::find()->count();

        return $this->render('index-admin', [
            'model_user' => $model_user,
            'agenda' => $agenda,
            'rapat' => $rapat,
            'role' => $role,
            'searchModel' => $searchModel,
            'datasekretaris' => $datasekretaris,
            'datadata' => $datadata,
            'datafisik' => $datafisik,
            'datasosbud' => $datasosbud,
            'dataekonomi' => $dataekonomi,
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
