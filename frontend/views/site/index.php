<?php

/** @var yii\web\View $this */
/** @var common\models\Book[] $latestBooks */

use yii\bootstrap5\Html;

$this->title = 'Library Store';
?>
<div class="site-index">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-4">
            <h1 class="display-6">Find your next favorite book</h1>
            <p class="lead">Discover curated titles, manage your cart, and review what you read.</p>
            <?= Html::a('Browse Catalog', ['/catalog/index'], ['class' => 'btn btn-primary btn-lg']) ?>
        </div>
    </div>

    <div class="body-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4">Latest arrivals</h2>
            <?= Html::a('View all', ['/catalog/index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        </div>
        <div class="row g-4">
            <?php if (empty($latestBooks)): ?>
                <div class="col-12 text-muted">No books available yet.</div>
            <?php else: ?>
                <?php foreach ($latestBooks as $book): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-1"><?= Html::encode($book->title) ?></h5>
                                <div class="text-muted small mb-2"><?= Html::encode($book->author->name ?? 'Unknown') ?></div>
                                <div class="fw-bold">$<?= number_format($book->price, 2) ?></div>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <?= Html::a('Details', ['/catalog/view', 'id' => $book->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
