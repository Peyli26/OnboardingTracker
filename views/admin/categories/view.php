<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\categories $model */

$this->title = $model->name;
\yii\web\YiiAsset::register($this);
?>
<div class="categories-view">

    <div class="d-flex gap-3">
        <?= Html::a(Yii::t('app', 'Назад'), ['index'], ['class' => 'btn admin-panel px-0']) ?>
        <?= Html::a(Yii::t('app', 'Изменить категорию'), ['update', 'id' => $model->id], ['class' => 'btn admin-panel px-0']) ?>
        <?= Html::a(Yii::t('app', 'Удалить категорию'), ['delete', 'id' => $model->id], [
            'class' => 'btn admin-panel delete px-0',
            'data' => [
                'confirm' => Yii::t('app', 'Уверены, что безвозвратно хотите удалить эту категорию?'),
                'method' => 'post',
            ],
        ]) ?>
    </div>

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
        ],
    ]) ?>

</div>
