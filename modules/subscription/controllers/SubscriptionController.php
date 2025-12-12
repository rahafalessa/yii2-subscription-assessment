<?php
namespace app\modules\subscription\controllers;

 use Yii;
 use yii\web\Controller;
 use yii\data\ActiveDataProvider;
 use yii\web\NotFoundHttpException;
 use yii\web\ForbiddenHttpException;
 use app\modules\subscription\models\Subscription;
 
 class SubscriptionController extends Controller
 {
     public function behaviors()
     {
         return array_merge(parent::behaviors(), [
             // AccessControl may be configured at application level; we still check owner attribute below.
         ]);
     }
 
     public function actionIndex()
     {
         $query = Subscription::find()->with(['user','plan'])->orderBy(['id' => SORT_DESC]);
         $dataProvider = new ActiveDataProvider([
             'query' => $query,
             'pagination' => ['pageSize' => 50],
         ]);
 
         return $this->render('index', [
             'dataProvider' => $dataProvider,
         ]);
     }
 
     public function actionView($id)
     {
         $model = $this->findModel($id);
 
         // Attribute-based access: owner or admin
         if (!Yii::$app->user->can('admin') && !$model->isOwner()) {
             throw new ForbiddenHttpException('You do not have permission to view this subscription.');
         }
 
         return $this->render('view', ['model' => $model]);
     }
 
     protected function findModel($id)
     {
         if (($model = Subscription::find()->with(['user','plan'])->andWhere(['id' => $id])->one()) !== null) {
             return $model;
         }
         throw new NotFoundHttpException('Subscription not found.');
     }
 }
