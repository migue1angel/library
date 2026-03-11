<?php

use common\models\User;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var backend\models\UserSearch $searchModel */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="user-index">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'username',
            'email:email',
            [
                'label' => 'Role',
                'value' => static function (User $model) {
                    $roles = \Yii::$app->authManager->getRolesByUser($model->id);
                    $roleNames = array_keys($roles);
                    return $roleNames[0] ?? '';
                },
            ],
            [
                'attribute' => 'status',
                'value' => static function (User $model) {
                    return $model->status;
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{role}',
                'buttons' => [
                    'role' => static function ($url, $model) {
                        return Html::a('Role', ['/user/update-role', 'id' => $model->id]);
                    },
                ],
            ],
        ],
    ]) ?>
</div>
