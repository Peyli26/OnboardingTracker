<?php

use app\models\categories;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\categoriesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Категории');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="categories-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::a(Yii::t('app', 'Добавить категорию'), ['create'], ['class' => 'btn btn-module py-0 mb-3']) ?>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,

        'tableOptions' => [
            'class' => 'table table-striped table-bordered align-middle mb-0',
        ],

        'options' => [
            'class' => 'table-responsive category-table',
        ],

        'columns' => [
            [
                'attribute' => 'id',
                'headerOptions' => ['style' => 'width: 50px;'],
                'contentOptions' => ['class' => 'text-nowrap'],
            ],
            [
                'attribute' => 'name',
                'contentOptions' => ['class' => 'category-name'],
            ],
            [
                'class' => ActionColumn::className(),
                'headerOptions' => ['style' => 'width: 110px;'],
                'contentOptions' => ['class' => 'text-nowrap'],
                'urlCreator' => function ($action, categories $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]); ?>


</div>
