<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Book $model */

$this->title = 'Update Book: ' . $model->title;
?>

<div class="book-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php // Mismo partial que create.php para evitar duplicar campos. ?>
    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
        'categories' => $categories,
    ]) ?>
</div>
