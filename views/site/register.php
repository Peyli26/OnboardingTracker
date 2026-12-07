<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\RegisterForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Регистрация';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label card-title'];
?>
<div class="mb-3">
    <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
</div>

<?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

<div class="row g-3">
    <div class="col-md-6 mb-0">
        <div class="w-100">
            <div class="mb-3">
                <?= $form->field($model, 'name', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'ФИО',
                        'autofocus' => true,
                    ],
                ])->textInput()->label('ФИО', $labelOptions) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'email', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Email',
                        'autofocus' => true,
                    ],
                ])->textInput()->label('Email', $labelOptions) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'password', [
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Пароль',
                    ],
                ])->passwordInput()->label('Пароль', $labelOptions) ?>
            </div>
        </div>
        <div class="d-grid gap-2">
            <?= Html::submitButton(
                'Зарегистрироваться',
                [
                    'class' => 'btn btn-module',
                    'name' => 'login-button',
                ],
            ) ?>
        </div>
        <?= Html::a(Yii::t('app', 'Страница авторизации'), ['login'], ['class' => 'btn admin-panel px-0']) ?>
    </div>
</div>


<?php ActiveForm::end(); ?>
