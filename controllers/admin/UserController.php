<?php

namespace app\controllers\admin;

use app\models\Categories;
use app\models\Modules;
use app\models\Progress;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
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
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => User::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $user = $this->findModel($id);
        $model = $user;

//        Фильтрация по категориям
        $categories = Categories::find()->all();
        $categoryId = Yii::$app->request->get('category');

        $userId = $user->id;

// Модули
        $query = Modules::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->with([
                'category',
                'progresses' => function ($query) use ($userId) {
                    $query->andWhere(['user_id' => $userId]);
                }
            ]);

        if ($categoryId) {
            $query->andWhere(['category_id' => $categoryId]);
        }

        $modules = $query->all();

        $totalModules = Modules::find()->count();
        $completedModules = Progress::find()
            ->where([
                'user_id' => $user->id,
                'completed' => true,
            ])
            ->count();

//        Процент пройденных модулей
        $progressPercent = $totalModules > 0
            ? round(($completedModules / $totalModules) * 100)
            : 0;

        return $this->render('view', [
            'user' => $user,
            'model' => $model,
            'modules' => $modules,
            'categories' => $categories,
            'categoryId' => $categoryId,
            'completedModules' => $completedModules,
            'totalModules' => $totalModules,
            'progressPercent' => $progressPercent,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->id == 1) {
                Yii::$app->session->setFlash('error', 'Изменить данные главного админа нельзя.');
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Данные пользователя изменены.');
                return $this->redirect(['view', 'id' => $model->id]);
            }else{
                Yii::$app->session->setFlash('error', 'Ошибка изменения данных.');
            }
        }

        return $this->render('/admin/user/update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->role !== 'admin') {
            $this->findModel($id)->delete();
            Yii::$app->session->setFlash('success', 'Пользователь удалён.');
        } else {
            Yii::$app->session->setFlash('error', 'Удалить админа нельзя.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'Пользователь не найден.'));
    }


    public function actionCompleted($id, $userId)
    {

        $module = Modules::findOne($id);

        if (!$module) {
            throw new NotFoundHttpException('Модуль не найден');
        }

        $progress = Progress::findOne([
            'user_id' => $userId,
            'module_id' => $module->id,
        ]);

        if (!$progress) {
            $progress = new Progress();
            $progress->user_id = $userId;
            $progress->module_id = $module->id;
        }

        $progress->completed = true;

        if ($progress->save(false)) {
            Yii::$app->session->setFlash('success', 'Модуль №' . $module->id . ' пройден.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка сохранения');
        }

        return $this->redirect(['view', 'id' => $userId]);
    }

    public function actionCanceled($id, $userId)
    {
        $progress = Progress::findOne([
            'id' => $id,
            'user_id' => $userId,
        ]);

        if (!$progress) {
            return $this->redirect(['view', 'id' => $userId]);
        }

        $progress->completed = false;

        if ($progress->save(false)) {
            Yii::$app->session->setFlash('info', 'Модуль №' . $progress->module_id . ' не пройден.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка сохранения.');
        }

        return $this->redirect(['view', 'id' => $userId]);
    }
}
