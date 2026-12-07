<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\modules $model */

$this->title = Yii::t('app', 'Изменение модуля');
?>
<div class="modules-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'role')->dropDownList([
        'admin' => 'Администраор',
        'user' => 'Сотрудник']) ?>


    <div class="form-group mt-3">
        <?= Html::submitButton(Yii::t('app', 'Сохранить модуль'), ['class' => 'btn btn-module']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
