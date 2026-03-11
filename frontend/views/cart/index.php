<?php

/** @var yii\web\View $this */
/** @var frontend\models\Cart $cart */
/** @var frontend\models\CartItem[] $items */
/** @var float $total */

use yii\bootstrap5\Html;

$this->title = 'Your Cart';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cart-index">
    <h1 class="h3 mb-4">Shopping Cart</h1>

    <?php if (empty($items)): ?>
        <p class="text-muted">Your cart is empty.</p>
        <?= Html::a('Browse Catalog', ['/catalog/index'], ['class' => 'btn btn-primary']) ?>
    <?php else: ?>
        <?= Html::beginForm(['update'], 'post') ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Book</th>
                    <th>Price</th>
                    <th style="width: 120px;">Quantity</th>
                    <th>Total</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <strong><?= Html::encode($item->book->title) ?></strong><br>
                            <small class="text-muted"><?= Html::encode($item->book->author->name ?? '') ?></small>
                        </td>
                        <td>$<?= number_format($item->book->price, 2) ?></td>
                        <td>
                            <?= Html::input('number', "quantities[{$item->book->id}]", $item->quantity, [
                                'class' => 'form-control',
                                'min' => 1,
                            ]) ?>
                        </td>
                        <td>$<?= number_format($item->getLineTotal(), 2) ?></td>
                        <td class="text-end">
                            <?= Html::a('Remove', ['remove', 'id' => $item->book->id], [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'data-method' => 'post',
                                'data-confirm' => 'Remove this item?',
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <?= Html::submitButton('Update Cart', ['class' => 'btn btn-outline-secondary']) ?>
                <?= Html::a('Clear Cart', ['clear'], [
                    'class' => 'btn btn-link text-danger',
                    'data-method' => 'post',
                    'data-confirm' => 'Clear the cart?',
                ]) ?>
            </div>
            <div class="text-end">
                <div class="h5">Total: $<?= number_format($total, 2) ?></div>
                <?= Html::a('Checkout', ['/checkout/index'], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
        <?= Html::endForm() ?>
    <?php endif; ?>
</div>
