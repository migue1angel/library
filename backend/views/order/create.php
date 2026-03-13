<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Order $order */
/** @var common\models\OrderItem[] $items */

$this->title = 'Create Order';
$this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'order' => $order,
        'items' => $items,
    ]) ?>
</div>
