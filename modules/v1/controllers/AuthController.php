<?php

namespace app\modules\v1\controllers;

use Yii;
use yii\rest\Controller;
use app\models\LoginForm;
use yii\filters\VerbFilter;
use yii\web\UnauthorizedHttpException;
use app\helpers\BehaviorsFromParamsHelper;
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
        if ($model->load(Yii::$app->getRequest()->getBodyParams(), '') && $model->login()) {
            $user = Yii::$app->user->identity;
            $response = [
                'username' => $user->username,
                'email' => $user->email,
                'isSuccess' => 200,
                'message' => 'login berhasil!',
                'token' => User::generateJwtToken(Yii::$app->user->identity->id),
            ];

            return $response;
        } else {
            throw new UnauthorizedHttpException('Login Gagal.');
        }
    }

    public function actionMasuk()
    {
        return ['data' => 'hello world'];
        // $model = new LoginForm();
        // if($model->load(Yii::$app->request->post(), '') && $model->login())
        // {
        //     $user = Yii::$app->user->identity;

        //     return [
        //         'data' => [
        //             'username' => $user->username,
        //             'email' => $user->email,
        //             'status_user' => $user->status,
        //             'token' => $user->auth_key,
        //         ],
        //         'status' => 200,
        //         'message' => 'login berhasil',
        //     ];
        // }
        // else
        // {
        //     throw new UnauthorizedHttpException('Login Gagal.');
        // }
    }

    public function actionData()
    {
        $model = TodoList::find()->orderBy(['jam' => SORT_ASC])->all();

        return $this->asJson([
            'data' => $model
        ]);
    }
}
