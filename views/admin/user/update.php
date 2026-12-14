<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\modules $model */

$this->title = Yii::t('app', 'Изменение пользователя');
$labelOptions = ['class' => 'form-label card-title'];
?>
<div class="modules-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <div class="mb-3">
        <?= $form->field($model, 'name')->textInput(['maxlength' => true])->label('ФИО', $labelOptions) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'email')->textInput(['maxlength' => true])->label('Email', $labelOptions) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'role')->dropDownList([
            'admin' => 'Администратор',
            'user' => 'Сотрудник'])
            ->label('Роль', $labelOptions) ?>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton(Yii::t('app', 'Сохранить пользователя'), ['class' => 'btn btn-module']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
