<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var float $totalSales */
/** @var array $ordersByStatus */
/** @var common\models\Book[] $lowStockBooks */
/** @var common\models\OrderItem[] $topSelling */

$this->title = 'Reports';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="report-index">
    <h1 class="h3 mb-4">Reports</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Total Sales</div>
                    <div class="h3 mb-0">$<?= number_format($totalSales, 2) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Orders by Status</div>
                    <div class="d-flex gap-4">
                        <div>Pending: <?= Html::encode((string) $ordersByStatus['pending']) ?></div>
                        <div>Shipped: <?= Html::encode((string) $ordersByStatus['shipped']) ?></div>
                        <div>Delivered: <?= Html::encode((string) $ordersByStatus['delivered']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Low Stock</h5>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($lowStockBooks as $book): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= Html::encode($book->title) ?></span>
                                <span class="text-danger">Stock: <?= Html::encode((string) $book->stock) ?></span>
                            </li>
                        <?php endforeach; ?>
                        <?php if (empty($lowStockBooks)): ?>
                            <li class="list-group-item text-muted">No low stock alerts.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Top Selling</h5>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($topSelling as $item): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= Html::encode($item->book->title ?? '') ?></span>
                                <span><?= Html::encode((string) $item->qty) ?> sold</span>
                            </li>
                        <?php endforeach; ?>
                        <?php if (empty($topSelling)): ?>
                            <li class="list-group-item text-muted">No sales data yet.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
