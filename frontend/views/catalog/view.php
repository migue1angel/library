<?php

/** @var yii\web\View $this */
/** @var common\models\Book $model */

/** @var frontend\models\ReviewForm $reviewForm */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Catalog', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$cover = $model->cover_image
        ? Html::img($model->cover_image, ['class' => 'img-fluid rounded', 'alt' => $model->title])
        : Html::tag('div', 'No Cover', ['class' => 'bg-light text-center py-5 rounded']);
?>
<div class="catalog-view">
    <div class="row g-4">
        <div class="col-md-4">
            <?= $cover ?>
        </div>
        <div class="col-md-8">
            <h1 class="h3"><?= Html::encode($model->title) ?></h1>
            <p class="text-muted"><?= Html::encode($model->author->name ?? 'Unknown') ?>
                · <?= Html::encode($model->category->name ?? '') ?></p>
            <div class="mb-3">
                <span class="h4 fw-bold">$<?= number_format($model->price, 2) ?></span>
                <span class="ms-3 text-warning">★ <?= number_format($model->averageRating, 1) ?></span>
            </div>
            <p><?= Html::encode($model->description) ?></p>
            <div class="d-flex gap-2">
                <?= Html::beginForm(['/cart/add', 'id' => $model->id], 'post') ?>
                <?= Html::hiddenInput('quantity', 1) ?>
                <?= Html::submitButton('Add to Cart', ['class' => 'btn btn-primary']) ?>
                <?= Html::endForm() ?>
                <?= Html::a('Back to Catalog', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
            <div class="mt-3 text-muted small">
                ISBN: <?= Html::encode($model->isbn) ?> · <b> Stock: <?= Html::encode((string)$model->stock) ?></b>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h2 class="h5">Reviews</h2>
        <?php if (Yii::$app->user->isGuest): ?>
            <p class="text-muted"><?= Html::a('Login', ['/site/login']) ?> to leave a review.</p>
        <?php else: ?>
            <?php $form = ActiveForm::begin(); ?>
            <div class="row g-3">
                <div class="col-md-2">
                    <?= $form->field($reviewForm, 'rating')->dropDownList([
                            5 => '5 - Excellent',
                            4 => '4 - Good',
                            3 => '3 - OK',
                            2 => '2 - Poor',
                            1 => '1 - Bad',
                    ]) ?>
                </div>
                <div class="col-md-10">
                    <?= $form->field($reviewForm, 'comment')->textarea(['rows' => 3]) ?>
                </div>
            </div>
            <?= Html::submitButton('Submit Review', ['class' => 'btn btn-primary']) ?>
            <?php ActiveForm::end(); ?>
        <?php endif; ?>

        <div class="mt-4">
            <?php if (empty($model->reviews)): ?>
                <p class="text-muted">No reviews yet.</p>
            <?php else: ?>
                <?php foreach ($model->reviews as $review): ?>
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <strong><?= Html::encode($review->user->username ?? 'Guest') ?></strong>
                            <span class="text-warning">★ <?= Html::encode((string)$review->rating) ?></span>
                        </div>
                        <p class="mb-1"><?= Html::encode($review->comment) ?></p>
                        <small class="text-muted"><?= Yii::$app->formatter->asDatetime($review->created_at) ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
