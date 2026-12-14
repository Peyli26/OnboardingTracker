<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
    [
        'label' => 'Авторизация',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
//    [
//        'label' => 'Профиль',
//        'url' => ['/site/profile'],
//        'visible' => !Yii::$app->user->isGuest,
//    ],
    [
        'label' => 'Регистрация',
        'url' => ['/site/register'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Модули',
        'url' => ['/admin/module/index'],
        'visible' => !Yii::$app->user->isGuest && Yii::$app->user->identity->role == 'admin',
    ],
    [
        'label' => 'Категории',
        'url' => ['/admin/categories/index'],
        'visible' => !Yii::$app->user->isGuest && Yii::$app->user->identity->role == 'admin',
    ],
    [
        'label' => 'Пользователи',
        'url' => ['/admin/user/index'],
        'visible' => !Yii::$app->user->isGuest && Yii::$app->user->identity->role == 'admin',
    ],
    [
        'label' => 'Выйти',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];

?>
<header class="mt-3">
    <div class="container-fluid px-2">
        <?php NavBar::begin([
            'brandLabel' => 'Onboarding Tracker',
            'brandUrl' => ['/site/profile'],
            'options' => [
                'class' => 'fw-bolder navbar navbar-expand-lg header-bg rounded-3 shadow-sm px-3',
            ],
        ]) ?>
        <?= Nav::widget([
            'options' => ['class' => 'fw-normal navbar-nav ms-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ]) ?>
        <?php NavBar::end() ?>
    </div>
</header>
