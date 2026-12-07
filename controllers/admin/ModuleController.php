<?php

namespace app\controllers\admin;

use app\models\Categories;
use app\models\modules;
use app\models\modulesSearch;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ModuleController implements the CRUD actions for modules model.
 */
class ModuleController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity->role == 'admin';
                        },
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists all modules models.
     *
     * @return string
     */
    public function actionIndex()
    {

        $categories = ArrayHelper::map(
            Categories::find()->all(),
            'id',
            'name'
        );

        $searchModel = new modulesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('/admin/modules/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'categories' => $categories,
        ]);
    }

    /**
     * Displays a single modules model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('/admin/modules/view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new modules model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new modules();

        $categories = ArrayHelper::map(
            Categories::find()->all(),
            'id',
            'name'
        );

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Модуль создан.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('/admin/modules/create', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    /**
     * Updates an existing modules model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $categories = ArrayHelper::map(
            Categories::find()->all(),
            'id',
            'name'
        );

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Данные модуля изменены.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('/admin/modules/update', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    /**
     * Deletes an existing modules model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        Yii::$app->session->setFlash('success', 'Модуль удалён.');

        return $this->redirect(['/admin/module/index']);
    }

    /**
     * Finds the modules model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return modules the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = modules::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
