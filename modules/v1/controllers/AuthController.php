<?php
     
namespace app\modules\v1\controllers;

use Yii;
use yii\rest\Controller;
use app\models\LoginForm;
use yii\filters\VerbFilter;
use yii\web\UnauthorizedHttpException;
use app\helpers\BehaviorsFromParamsHelper;
 
/**
 * Auth Controller API
 */
class AuthController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors = BehaviorsFromParamsHelper::behaviors($behaviors);
        $behaviors['authenticator']['except'] = ['masuk'];
        $behaviors['verbs'] = [
            'class' => VerbFilter::className(),
            'actions' => [
                'masuk' => ['post'],
            ],
        ];
        
        return $behaviors;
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
}