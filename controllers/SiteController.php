<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Categories;
use app\models\Modules;
use app\models\Progress;
use app\models\RegisterForm;
use Yii;
use app\models\LoginForm;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     */
    public function actionIndex()
    {
//        return $this->render('index');

        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }
        return $this->redirect(['profile']);
    }

    /**
     * Login action.
     *
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['profile']);
        }

        $model = new LoginForm($this->security);

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        return $this->render('login', ['model' => $model]);
    }

    public function actionRegister(){

        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['profile']);
        }

        $model = new RegisterForm();

        if ($model->load($this->request->post())) {
            $user = $model->register();
            if ($user) {
                Yii::$app->user->login($user);
                return $this->goBack();
            }
        }

        $model->password = '';

        return $this->render('register', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays homepage.
     *
     */
    public function actionProfile()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['login']);
        }

        $user = Yii::$app->user->identity;

//        Фильтрация по категориям
        $categories = Categories::find()->all();
        $categoryId = Yii::$app->request->get('category');


//        Модули
        $query = Modules::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->with(['category', 'progress']);
        if ($categoryId) {
            $query->andWhere(['category_id' => $categoryId]);
        }
        $modules = $query->all();
        $totalModules = Modules::find()->count();
        $completedModules = Progress::find()
            ->where([
                'user_id' => Yii::$app->user->id,
                'completed' => true,
            ])
            ->count();

//        Процент пройденных модулей
        $progressPercent = $totalModules > 0
            ? round(($completedModules / $totalModules) * 100)
            : 0;

        return $this->render('profile', [
            'user' => $user,
            'modules' => $modules,
            'categories' => $categories,
            'categoryId' => $categoryId,
            'completedModules' => $completedModules,
            'totalModules' => $totalModules,
            'progressPercent' => $progressPercent,
        ]);
    }

    public function actionCompleted($id)
    {

        $module = Modules::findOne($id);

        if (!$module) {
            throw new NotFoundHttpException('Модуль не найден');
        }

        $progress = Progress::findOne([
            'user_id' => Yii::$app->user->id,
            'module_id' => $module->id,
        ]);

        if (!$progress) {
            $progress = new Progress();
            $progress->user_id = Yii::$app->user->id;
            $progress->module_id = $module->id;
        }

        $progress->completed = true;

        if ($progress->save(false)) {
            Yii::$app->session->setFlash('success', 'Модуль №'. $module->id . ' пройден');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка сохранения');
        }

        return $this->redirect(['profile']);
    }

    public function actionCanceled($id)
    {
        $progress = Progress::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id,
        ]);

        if (!$progress) {
            return $this->redirect(['profile']);
        }

        $progress->completed = false;

        if ($progress->save(false)) {
            Yii::$app->session->setFlash('info', 'Модуль №'. $progress->module_id. ' не пройден');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка сохранения');
        }

        return $this->redirect(['profile']);
    }
}
