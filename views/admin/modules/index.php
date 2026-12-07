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
//        'filterModel' => $searchModel,
        'columns' => [
//            ['class' => 'yii\grid\SerialColumn'],


            ['attribute' => 'id', 'headerOptions' => ['style' => 'width: 0px;']],
            'title',
            ['attribute' => 'category_id', 'value' => 'category.name'],
//            'category_id',
            'description',
            'created_at',
            //'updated_at',
            [
                'class' => ActionColumn::className(),

                'urlCreator' => function ($action, modules $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
