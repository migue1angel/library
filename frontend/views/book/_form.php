<?php

use common\models\Book;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var Book $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $authors */
/** @var array $categories */
?>

<div class="book-form">
    <?php // ID fijo para facilitar reuso y automatización de pruebas. ?>
    <?php $form = ActiveForm::begin(['id' => 'book-form']); ?>

    <?php // Cada campo refleja las reglas declaradas en Book::rules(), reforzando Validación + Formularios ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'author_id')->dropDownList($authors, ['prompt' => 'Select author']) ?>

    <?= $form->field($model, 'category_id')->dropDownList($categories, ['prompt' => 'Select category']) ?>

    <?= $form->field($model, 'price')->input('number', ['step' => '0.01']) ?>

    <?= $form->field($model, 'stock')->input('number', ['min' => 0]) ?>

    <?= $form->field($model, 'cover_image')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

    <?= $form->field($model, 'published_at')->input('date') ?>

    <?= $form->field($model, 'status')->dropDownList(Book::statusList()) // Utiliza labels definidos en el modelo ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
