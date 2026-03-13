<?php

use common\models\Book;
use common\models\Order;
use common\models\OrderItem;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var Order $order */
/** @var OrderItem[] $items */
?>

<div class="order-form">

    <h1 class="h3 mb-4">Order</h1>
    <div class="row">
        <div class="col-lg-12">
            <div class="card container">
                <?php $form = ActiveForm::begin() ?>
                <?= $form->field($order, 'user_id')->input('text') ?>

            </div>
        </div>
    </div>
</div>


