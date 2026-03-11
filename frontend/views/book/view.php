<?php

use common\models\Book;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var Book $model */

$this->title = $model->title;
?>

<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php // Acciones principales del detalle. ?>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php // DetailView muestra el registro según la sección "Detail Views" de la guía. ?>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'isbn',
            [
                'label' => 'Author',
                'value' => $model->author->name ?? '',
            ],
            [
                'label' => 'Category',
                'value' => $model->category->name ?? '',
            ],
            'price:currency',
            'stock',
            'cover_image',
            'description:ntext',
            'published_at:date',
            [
                'attribute' => 'status',
                'value' => $model->getStatusLabel(), // Presenta el texto amigable en vez del entero.
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>
</div>
