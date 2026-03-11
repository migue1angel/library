<?php

use common\models\Book;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var backend\models\BookSearch $searchModel */

$this->title = 'Books';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-index">
    <p><?= Html::a('Create Book', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            'isbn',
            [
                'label' => 'Author',
                'value' => static function (Book $model) {
                    return $model->author->name ?? '';
                },
            ],
            [
                'label' => 'Category',
                'value' => static function (Book $model) {
                    return $model->category->name ?? '';
                },
            ],
            'price:currency',
            'stock',
            [
                'attribute' => 'status',
                'value' => static function (Book $model) {
                    return $model->getStatusLabel();
                },
                'filter' => Book::statusList(),
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]) ?>
</div>
