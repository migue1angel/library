<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\User $user */
/** @var array $roleOptions */
/** @var string $selectedRole */

$this->title = 'Assign Role: ' . $user->username;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="user-update-role">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($user, 'id')->hiddenInput()->label(false) ?>

    <div class="mb-3">
        <?= Html::label('Role', 'role', ['class' => 'form-label']) ?>
        <?= Html::dropDownList('role', $selectedRole, $roleOptions, ['class' => 'form-select']) ?>
    </div>

    <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Back', ['index'], ['class' => 'btn btn-outline-secondary']) ?>

    <?php ActiveForm::end(); ?>
</div>
