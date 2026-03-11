<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Book $model */
/** @var array $authors */
/** @var array $categories */

$this->title = 'Update Book: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Books', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
        'categories' => $categories,
    ]) ?>
</div>
