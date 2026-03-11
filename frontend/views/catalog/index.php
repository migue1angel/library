<?php

/** @var yii\web\View $this */
/** @var frontend\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\widgets\ListView;

$this->title = 'Book Catalog';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="catalog-index">
    <div class="mb-4">
        <h1 class="h3">Browse Books</h1>
        <p class="text-muted">Search by title, author, category, or ISBN.</p>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'method' => 'get',
                'action' => ['index'],
            ]); ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <?= $form->field($searchModel, 'title')->textInput(['placeholder' => 'Title'])->label(false) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'author_name')->textInput(['placeholder' => 'Author'])->label(false) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'category_name')->textInput(['placeholder' => 'Category'])->label(false) ?>
                </div>
                <div class="col-md-2">
                    <?= $form->field($searchModel, 'isbn')->textInput(['placeholder' => 'ISBN'])->label(false) ?>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Reset', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_item',
        'layout' => "<div class=\"row g-4\">{items}</div>\n<div class=\"mt-4\">{pager}</div>",
        'itemOptions' => ['class' => 'col-md-6 col-lg-4'],
    ]) ?>
</div>
