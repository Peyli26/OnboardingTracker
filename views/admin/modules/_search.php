<?php

use app\models\Categories;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\modulesSearch $model */
/** @var yii\widgets\ActiveForm $form */

$categories = ArrayHelper::map(
    Categories::find()->all(),
    'id',
    'name'
);

?>

<div class="modules-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <div class="row g-3">
        <div class="col-md-6 mb-3">
            <p class="mb-1">Поиск по категориям</p>

            <div class="w-100">
                <?= $form->field($model, 'category_id')
                    ->dropDownList($categories, [
                        'prompt' => 'Все категории',
                        'class' => 'form-select w-100 mb-2',
                    ])
                    ->label(false) ?>
            </div>

            <div class="d-flex gap-2">
                <?= Html::submitButton(Yii::t('app', 'Фильтровать'), [
                    'class' => 'btn btn-module py-0'
                ]) ?>

                <?= Html::a(Yii::t('app', 'Сбросить'), ['index'], [
                    'class' => 'btn btn-outline-secondary'
                ]) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>


</div>
