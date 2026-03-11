<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'My Profile';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="profile-index">
    <h1 class="h3 mb-4">My Orders</h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            [
                'attribute' => 'created_at',
                'format' => ['datetime'],
            ],
            [
                'attribute' => 'total',
                'format' => ['currency'],
            ],
            [
                'label' => 'Status',
                'value' => static function ($model) {
                    return $model->getStatusLabel();
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
                'buttons' => [
                    'view' => static function ($url, $model) {
                        return Html::a('View', ['/profile/order', 'id' => $model->id]);
                    },
                ],
            ],
        ],
    ]) ?>
</div>
