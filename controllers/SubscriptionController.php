<?php
namespace app\modules\subscription\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\modules\subscription\models\Subscription;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class SubscriptionController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index','view','cancel'],
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        // view/cancel: owner or admin
                        'actions' => ['view','cancel'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            $id = Yii::$app->request->get('id');
                            if (Yii::$app->user->can('admin')) {
                                return true;
                            }
                            if (!$id) {
                                return false;
                            }
                            $model = Subscription::findOne($id);
                            return $model && $model->isOwner(Yii::$app->user->id);
                        }
                    ]
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        // Eager load user and plan to prevent N+1
        $query = Subscription::find()->with(['user', 'plan']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', ['model' => $model]);
    }

    public function actionCancel($id)
    {
        $model = $this->findModel($id);
        if ($model->cancel()) {
            Yii::$app->session->setFlash('success', 'Subscription cancelled.');
        } else {
            Yii::$app->session->setFlash('error', 'Unable to cancel subscription.');
        }
        return $this->redirect(['view', 'id' => $id]);
    }

    protected function findModel($id)
    {
        if (($model = Subscription::find()->with(['user','plan'])->where(['id' => $id])->one()) !== null) {
            // attribute-based security has been applied by AccessControl matchCallback
            return $model;
        }
        throw new NotFoundHttpException('Subscription not found.');
    }
}
