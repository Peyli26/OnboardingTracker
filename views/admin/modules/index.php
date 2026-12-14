<?php

use app\models\modules;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use app\models\Categories;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\modulesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Модули');

$categories = ArrayHelper::map(
    Categories::find()->all(),
    'id',
    'name'
);
?>
<div class="modules-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Добавить модуль'), ['create'], ['class' => 'btn btn-module py-0 mb-3']) ?>
    </p>

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,

        'tableOptions' => [
            'class' => 'table table-striped table-bordered align-middle',
        ],
        'options' => [
            'class' => 'table-responsive',
        ],

        'columns' => [
            [
                'attribute' => 'id',
                'headerOptions' => ['style' => 'width: 50px;'],
                'contentOptions' => ['class' => 'text-nowrap'],
            ],
            [
                'attribute' => 'title',
                'contentOptions' => [ 'style' => 'min-width: 150px; max-width: 200px; white-space: normal;',],
            ],
            [
                'attribute' => 'category_id',
                'value' => 'category.name',
            ],
            [
                'attribute' => 'description',
                'contentOptions' => [
                    'style' => 'min-width: 200px; max-width: 300px; white-space: normal;',
                ],
            ],
            [
                'attribute' => 'created_at',
                'contentOptions' => [ 'style' => 'min-width: 100px; max-width: 100px; white-space: normal;',],
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, modules $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]); ?>


</div>
