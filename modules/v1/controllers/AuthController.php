<?php

namespace app\modules\v1\controllers;

use Yii;
use yii\rest\Controller;
use app\models\LoginForm;
use yii\filters\VerbFilter;
use yii\web\UnauthorizedHttpException;
use app\helpers\BehaviorsFromParamsHelper;
use app\models\AgendaKegiatan;
use app\models\JadwalRapat;
use app\models\Pegawai;
use app\models\TodoList;
use app\models\User;
use app\models\Users;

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

    public function actionMasuk()
    {
        return $this->asJson([
            'data' => 'hello world',
            'message' => 100,
        ]);
    }

    public function actionData()
    {
        return $this->asJson([
            'status' => 200,
            'name' => true,
        ]);
    }

    public function actionGetAgenda()
    {
        $agenda = AgendaKegiatan::find()->all();
        return [
            'agenda' => $agenda,
        ];
    }
}
