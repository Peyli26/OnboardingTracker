<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Пользователи');
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,

        'tableOptions' => [
            'class' => 'table table-striped table-bordered align-middle',
        ],
        'options' => [
            'class' => 'table-responsive',
        ],

        'columns' => [
//            ['class' => 'yii\grid\SerialColumn'],

            ['attribute' => 'id', 'headerOptions' => ['style' => 'width: 0px;']],
            'name',
            'email:email',
            ['attribute' => 'role', 'value' => function($model){
                if($model->role == 'admin'){
                    return 'Администратор';
                } return 'Сотрудник';
            }],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
