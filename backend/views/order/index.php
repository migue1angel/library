<?php

use common\models\Order;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var backend\models\OrderSearch $searchModel */

$this->title = 'Orders';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="order-index">
    <p><?= Html::a('Create Order', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'label' => 'Customer',
                'value' => static function (Order $model) {
                    return $model->user->username ?? '';
                },
            ],
            'total:currency',
            [
                'attribute' => 'status',
                'value' => static function (Order $model) {
                    return $model->getStatusLabel();
                },
                'filter' => Order::statusList(),
            ],
            'created_at:datetime',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update}',
            ],
        ],
    ]) ?>
</div>
