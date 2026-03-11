<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Book $model */

$this->title = 'Create Book';
?>

<div class="book-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php // Reutilizamos el mismo formulario parcial para mantener consistencia con update. ?>
    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
        'categories' => $categories,
    ]) ?>
</div>
