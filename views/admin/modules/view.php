<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\modules $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Modules'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="modules-view">

    <div class="d-flex gap-3">
        <?= Html::a(Yii::t('app', 'Назад'), ['index'], ['class' => 'btn admin-panel px-0']) ?>
        <?= Html::a(Yii::t('app', 'Изменить модуль'), ['update', 'id' => $model->id], ['class' => 'btn admin-panel px-0']) ?>
        <?= Html::a(Yii::t('app', 'Удалить модуль'), ['delete', 'id' => $model->id], [
            'class' => 'btn admin-panel delete px-0',
            'data' => [
                'confirm' => Yii::t('app', 'Уверены, что безвозвратно хотите удалить этот модуль?'),
                'method' => 'post',
            ],
        ]) ?>
    </div>

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'category_id',
            'title',
            'description',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
