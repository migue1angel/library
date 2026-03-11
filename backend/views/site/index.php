<?php

/** @var yii\web\View $this */
/** @var int $totalOrders */
/** @var int $totalUsers */
/** @var int $totalBooks */
/** @var int $pendingOrders */
/** @var int $lowStock */

$this->title = 'Dashboard';
?>
<div class="site-index">
    <div class="mb-4">
        <h1 class="h3">Dashboard</h1>
        <p class="text-muted">Sales, users, and stock at a glance.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Total Orders</div>
                    <div class="h3 mb-0"><?= $totalOrders ?></div>
                    <div class="text-warning">Pending: <?= $pendingOrders ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Customers</div>
                    <div class="h3 mb-0"><?= $totalUsers ?></div>
                    <div class="text-muted">Active users</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Books in Catalog</div>
                    <div class="h3 mb-0"><?= $totalBooks ?></div>
                    <div class="text-danger">Low stock: <?= $lowStock ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
