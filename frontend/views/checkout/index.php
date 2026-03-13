<?php

/** @var yii\web\View $this */
/** @var frontend\models\CheckoutForm $model */
/** @var frontend\models\Cart $cart */
/** @var frontend\models\CartItem[] $items */

/** @var float $total */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Checkout';
$this->params['breadcrumbs'][] = $this->title;

$paymentOptions = [
        'card' => 'Card (simulated)',
        'cod' => 'Cash on Delivery',
];
?>
    <div class="checkout-index">
        <h1 class="h3 mb-4">Checkout</h1>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body">
                        <?php $form = ActiveForm::begin(); ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <?= $form->field($model, 'shipping_name')->textInput() ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'shipping_phone')->textInput() ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'payment_method')->dropDownList($paymentOptions) ?>
                            </div>
                            <div class="col-12">
                                <?= $form->field($model, 'shipping_address1')->textInput() ?>
                            </div>
                            <div class="col-12">
                                <?= $form->field($model, 'shipping_address2')->textInput() ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'shipping_city')->textInput() ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'shipping_state')->textInput() ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'shipping_postal_code')->textInput() ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'shipping_country')->textInput(['value' => 'Mexico']) ?>
                            </div>
                            <div class="col-md-6" id="card-number" style="display: none">
                                <?= $form->field($model, 'card_number')->textInput(['placeholder' => '1234 5678 9012 3456']) ?>
                            </div>
                        </div>

                        <?= $form->errorSummary($model) ?>

                        <div class="mt-3">
                            <?= Html::submitButton('Place Order', ['class' => 'btn btn-primary']) ?>
                            <?= Html::a('Back to Cart', ['/cart/index'], ['class' => 'btn btn-outline-secondary']) ?>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($items as $item): ?>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><?= Html::encode($item->book->title) ?> x <?= $item->quantity ?></span>
                                    <span>$<?= number_format($item->getLineTotal(), 2) ?></span>
                                </li>
                            <?php endforeach; ?>
                            <li class="list-group-item d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span>$<?= number_format($total, 2) ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $this->registerJsFile("@web/js/checkout.js", ['depends' => [\yii\web\JqueryAsset::class]]); ?>