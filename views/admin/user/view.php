<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\Categories;
use app\models\Progress;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/* @var $modules Categories[]|Progress[]|ActiveRecord[] */


$this->title = $model->name;
\yii\web\YiiAsset::register($this);

$this->registerJs(<<<JS
const filterButtons = document.querySelectorAll('[data-filter]');
const modules = document.querySelectorAll('.module-item');
const noModulesMessage = document.getElementById('no-modules-message');

filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        const filter = button.dataset.filter;

        filterButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        let visibleCount = 0;

        modules.forEach(module => {
            const status = module.dataset.status;
            const hide = filter !== 'all' && status !== filter;

            module.classList.toggle('d-none', hide);

            if (!hide) {
                visibleCount++;
            }
        });

        noModulesMessage.classList.toggle('d-none', visibleCount > 0);
    });
});
JS
);

?>
<div class="user-view">

    <div class="d-flex gap-3">
        <?= Html::a(Yii::t('app', 'Назад'), ['index'], ['class' => 'btn admin-panel px-0']) ?>
        <?= Html::a(Yii::t('app', 'Изменить пользователя'), ['update', 'id' => $model->id], ['class' => 'btn admin-panel px-0']) ?>
        <?php if ($user->role !== 'admin'): ?>
            <?= Html::a(Yii::t('app', 'Удалить пользователя'), ['delete', 'id' => $model->id], [
                'class' => 'btn admin-panel delete px-0',
                'data' => [
                    'confirm' => Yii::t('app', 'Уверены, что безвозвратно хотите удалить этого пользователя?'),
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <h1>Данные пользователя</h1>
        <div>
            <p class="m-0"><strong>ID: </strong><?= $user->id ?></p>
            <p class="m-0"><strong>ФИО: </strong><?= $user->name ?></p>
            <p class="m-0"><strong>Email: </strong><?= $user->email ?></p>
            <p class="m-0">
                <strong>Роль: </strong><?php if ($user->role == 'admin'): ?>администратор<?php else: ?>сотрудник<?php endif; ?>
            </p>
        </div>
    </div>
    <div class="mb-3">
        <h1>Модули пользователя</h1>

        <p><strong> Пройдено <?= $completedModules ?> из <?= $totalModules ?> модулей (<?= $progressPercent ?>
                %)</strong></p>

        <div class="row g-3">
            <div class="col-md-6 m-0">
                <div class="progress my-2" role="progressbar"
                     aria-valuenow="<?= $progressPercent ?>"
                     aria-valuemin="0"
                     aria-valuemax="100">
                    <div class="progress-bar"
                         style="width: <?= $progressPercent ?>%">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6 m-0 my-3">
            <p class="mb-1">Поиск по категориям</p>
            <?= Html::beginForm(['view', 'id' => $user->id], 'get', ['class' => 'w-100']) ?>

            <?= Html::dropDownList('category', $categoryId,
                ArrayHelper::map($categories, 'id', 'name'), [
                    'prompt' => 'Все категории',
                    'class' => 'form-select w-100 mb-2',
                ]) ?>

            <div class="d-flex gap-2">
                <?= Html::submitButton('Фильтровать', ['class' => 'btn btn-module']) ?>
                <?= Html::a('Сбросить', ['view', 'id' => $user->id], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?= Html::endForm() ?>
        </div>
    </div>

    <div class="mb-3">
        <div class="completed-filter border-0 d-flex gap-3" role="group">
            <button type="button" class="btn active p-0" data-filter="all">
                Все
            </button>
            <button type="button" class="btn p-0" data-filter="completed">
                Пройдено
            </button>
            <button type="button" class="btn p-0" data-filter="uncompleted">
                Не пройдено
            </button>
        </div>
    </div>

    <?php if (!$modules): ?>
        <p class="gray mb-0">Нет модулей</p>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($modules as $module): ?>
                <?php
                $progress = $module->progresses[0] ?? null;
                $completed = $progress && $progress->completed;
                ?>
                <p class="gray mb-0 d-none" id="no-modules-message">
                    Нет модулей
                </p>

                <div class="col-md-6 module-item"
                     data-status="<?= $completed ? 'completed' : 'uncompleted' ?>">
                    <div class="card p-2 card-body rounded-3 border-1 d-flex flex-column justify-content-between">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <p class="card-title m-0"><?= Html::encode($module->title) ?></p>

                                <?php if ($completed): ?>
                                    <p class="m-0 fw-bold module-completed">✓</p>
                                <?php endif; ?>
                            </div>

                            <p class="gray mb-1">Модуль №<?= $module->id ?>
                                , <?= Html::encode($module->category->name) ?></p>
                            <p class="card-text"><?= Html::encode($module->description) ?></p>
                        </div>

                        <div>
                            <?php if ($completed): ?>
                                <?= Html::a('Отметить непройденным', [
                                    'canceled',
                                    'id' => $progress->id,
                                    'userId' => $user->id
                                ], ['class' => 'btn btn-outline-secondary']) ?>
                            <?php else: ?>
                                <?= Html::a('Отметить пройденным', [
                                    'completed',
                                    'id' => $module->id,
                                    'userId' => $user->id
                                ], ['class' => 'btn btn-module py-0']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
