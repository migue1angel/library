<?php

namespace backend\controllers;

use backend\models\UserSearch;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class UserController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['admin'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdateRole(int $id)
    {
        $user = $this->findModel($id);
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles();
        $roleOptions = [];
        foreach ($roles as $role) {
            $roleOptions[$role->name] = $role->name;
        }

        $currentRoles = array_keys($auth->getRolesByUser($user->id));
        $selectedRole = $currentRoles[0] ?? '';

        if (Yii::$app->request->isPost) {
            $selectedRole = (string) Yii::$app->request->post('role');
            $auth->revokeAll($user->id);
            if ($selectedRole && isset($roles[$selectedRole])) {
                $auth->assign($roles[$selectedRole], $user->id);
            }
            Yii::$app->session->setFlash('success', 'Role updated.');
            return $this->redirect(['index']);
        }

        return $this->render('update-role', [
            'user' => $user,
            'roleOptions' => $roleOptions,
            'selectedRole' => $selectedRole,
        ]);
    }

    private function findModel(int $id): User
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested user does not exist.');
    }
}
