<?php

use common\models\Book;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var Book $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="book-form">
    <?php // ID fijo para facilitar reuso y automatización de pruebas. ?>
    <?php $form = ActiveForm::begin(['id' => 'book-form']); ?>

    <?php // Cada campo refleja las reglas declaradas en Book::rules(), reforzando Validación + Formularios ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'author')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'published_at')->input('date') ?>

    <?= $form->field($model, 'status')->dropDownList(Book::statusList()) // Utiliza labels definidos en el modelo ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
