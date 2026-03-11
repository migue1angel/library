<?php

/** @var yii\web\View $this */
/** @var common\models\Order $model */

use yii\bootstrap5\Html;

$this->title = 'Order #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'My Profile', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="profile-order">
    <h1 class="h3 mb-4">Order #<?= Html::encode((string) $model->id) ?></h1>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Shipping</h5>
                    <p class="mb-0"><?= Html::encode($model->shipping_name) ?></p>
                    <p class="mb-0"><?= Html::encode($model->shipping_address1) ?></p>
                    <?php if ($model->shipping_address2): ?>
                        <p class="mb-0"><?= Html::encode($model->shipping_address2) ?></p>
                    <?php endif; ?>
                    <p class="mb-0"><?= Html::encode($model->shipping_city) ?>, <?= Html::encode($model->shipping_state ?? '') ?></p>
                    <p class="mb-0"><?= Html::encode($model->shipping_postal_code) ?>, <?= Html::encode($model->shipping_country) ?></p>
                    <p class="mb-0">Phone: <?= Html::encode($model->shipping_phone) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Order Info</h5>
                    <p class="mb-0">Status: <?= Html::encode($model->getStatusLabel()) ?></p>
                    <p class="mb-0">Payment: <?= Html::encode($model->payment_method) ?></p>
                    <p class="mb-0">Total: $<?= number_format($model->total, 2) ?></p>
                </div>
            </div>
        </div>
    </div>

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
