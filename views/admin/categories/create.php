<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\categories $model */

$this->title = Yii::t('app', 'Новая категория');
$labelOptions = ['class' => 'form-label card-title'];
?>
<div class="categories-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true])->label('Название', $labelOptions) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(Yii::t('app', 'Создать категорию'), ['class' => 'btn btn-module']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
