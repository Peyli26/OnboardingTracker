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
    <h1 class="mb-0"><?= Html::encode($this->title) ?></h1>
    <?= Html::a(Yii::t('app', 'Перейти на страницу авторизации'), ['login'], ['class' => 'text-decoration-none admin-panel px-0']) ?>
</div>

<div class="mb-3">
    <p class="mb-0"><strong>Требования к полям:</strong></p>
    <p class="mb-0"><strong>ФИО:</strong> только кириллица, пробелы и дефисы. Не более 60 символов.</p>
    <p class="mb-0"><strong>Email:</strong> действительная почта. Не более 50 символов.</p>
    <p class="mb-0"><strong>Пароль:</strong> только латиница, цифры и знак !. Не менее 6 символов. </p>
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
            <div class="mb-3">
                <?= $form->field($model, 'role')->dropDownList([
                    'admin' => 'Администратор',
                    'user' => 'Сотрудник'])
                    ->label('Роль', $labelOptions) ?>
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
    </div>
</div>


<?php ActiveForm::end(); ?>
