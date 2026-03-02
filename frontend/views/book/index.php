<?php

use common\models\Book;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var frontend\models\BookSearch $searchModel */

$this->title = 'Books';
?>

<div class="book-index">
    <?php // Acceso rápido a la pantalla de creación. ?>
    <p><?= Html::a('Create Book', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?php // GridView implementa la sección "Displaying Data in Grids" de la guía. ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            'author',
            'published_at:date',
            [
                'attribute' => 'status',
                'value' => static function (Book $model) {
                    return $model->getStatusLabel();
                },
                'filter' => Book::statusList(), // Dropdown reutiliza helpers del modelo.
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]) ?>
</div>
