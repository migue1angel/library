<?php

/** @var common\models\Book $model */

use yii\bootstrap5\Html;

$cover = $model->cover_image
    ? Html::img($model->cover_image, ['class' => 'img-fluid rounded', 'alt' => $model->title])
    : Html::tag('div', 'No Cover', ['class' => 'bg-light text-center py-5 rounded']);
?>
<div class="card h-100">
    <div class="card-body">
        <div class="mb-3">
            <?= $cover ?>
        </div>
        <h5 class="card-title mb-1"><?= Html::encode($model->title) ?></h5>
        <div class="text-muted small mb-2">
            <?= Html::encode($model->author->name ?? 'Unknown') ?> · <?= Html::encode($model->category->name ?? '') ?>
        </div>
        <div class="d-flex align-items-center justify-content-between">
            <div class="fw-bold">$<?= number_format($model->price, 2) ?></div>
            <div class="text-warning">★ <?= number_format($model->averageRating, 1) ?></div>
        </div>
    </div>
    <div class="card-footer bg-white border-0">
        <?= Html::a('View Details', ['view', 'id' => $model->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
        <?= Html::beginForm(['/cart/add', 'id' => $model->id], 'post', ['class' => 'd-inline']) ?>
        <?= Html::hiddenInput('quantity', 1) ?>
        <?= Html::submitButton('Add to Cart', ['class' => 'btn btn-primary btn-sm']) ?>
        <?= Html::endForm() ?>
    </div>
</div>
