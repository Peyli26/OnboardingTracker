<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\modules $model */

$this->title = Yii::t('app', 'Новый модуль');
$labelOptions = ['class' => 'form-label card-title'];
?>
<div class="modules-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <div class="mb-3">
        <?= $form->field($model, 'title')->textInput(['maxlength' => true])->label('Название модуля', $labelOptions) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'category_id')->dropDownList($categories)->label('Категория', $labelOptions) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea(['rows' => 4])->label('Описание', $labelOptions) ?>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton(Yii::t('app', 'Создать модуль'), ['class' => 'btn btn-module']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
