 <?php
 use yii\widgets\DetailView;
 use yii\helpers\Html;
 
 /* @var $this yii\web\View */
 /* @var $model app\modules\subscription\models\Subscription */
 
 $this->title = "Subscription #{$model->id}";
 $this->params['breadcrumbs'][] = ['label' => 'Subscriptions', 'url' => ['index']];
 $this->params['breadcrumbs'][] = $this->title;
 ?>
 <div class="subscription-view">
     <h1><?= Html::encode($this->title) ?></h1>
 
     <?= DetailView::widget([
         'model' => $model,
         'attributes' => [
             'id',
             [
                 'label' => 'User',
                 'value' => $model->user ? $model->user->username : $model->user_id,
             ],
             [
                 'label' => 'Plan',
                 'value' => $model->plan ? $model->plan->name : $model->plan_id,
             ],
             'type',
             'status',
             [
                 'attribute' => 'start_at',
                 'format' => ['datetime', 'php:Y-m-d H:i'],
             ],
             [
                 'attribute' => 'end_at',
                 'format' => ['datetime', 'php:Y-m-d H:i'],
             ],
             [
                 'attribute' => 'paid_at',
                 'format' => ['datetime', 'php:Y-m-d H:i'],
             ],
         ],
     ]) ?>
 
 </div>
 
