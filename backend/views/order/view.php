<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Order $model */

$this->title = 'Order #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="order-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update Status', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Customer',
                'value' => $model->user->username ?? '',
            ],
            'total:currency',
            [
                'label' => 'Status',
                'value' => $model->getStatusLabel(),
            ],
            'payment_method',
            'shipping_name',
            'shipping_phone',
            'shipping_address1',
            'shipping_address2',
            'shipping_city',
            'shipping_state',
            'shipping_postal_code',
            'shipping_country',
            'created_at:datetime',
        ],
    ]) ?>

    <div class="mt-4">
        <h5>Items</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>
                    <th>Book</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($model->items as $item): ?>
                    <tr>
                        <td><?= Html::encode($item->book->title ?? '') ?></td>
                        <td><?= Html::encode((string) $item->quantity) ?></td>
                        <td>$<?= number_format($item->unit_price, 2) ?></td>
                        <td>$<?= number_format($item->line_total, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
