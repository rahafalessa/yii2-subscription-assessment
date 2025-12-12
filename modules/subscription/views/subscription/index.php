  <?php
  use yii\grid\GridView;
  use yii\helpers\Html;
  use yii\widgets\Pjax;
  
  /* @var $this yii\web\View */
  /* @var $dataProvider yii\data\ActiveDataProvider */
  
  $this->title = 'Subscriptions';
  $this->params['breadcrumbs'][] = $this->title;
  ?>
  <div class="subscription-index">
      <h1><?= Html::encode($this->title) ?></h1>
  
      <?php Pjax::begin(); ?>
      <?= GridView::widget([
          'dataProvider' => $dataProvider,
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
              'id',
              [
                  'attribute' => 'user_id',
                  'value' => function($m) { return $m->user ? $m->user->username : $m->user_id; },
              ],
              [
                  'attribute' => 'plan_id',
                  'value' => function($m) { return $m->plan ? $m->plan->name : $m->plan_id; },
              ],
              'type',
              'status',
              [
                  'attribute' => 'start_at',
                  'format' => ['datetime', 'php:Y-m-d H:i'],
                  'value' => function($m){ return $m->start_at ? $m->start_at : null; }
              ],
              [
                  'attribute' => 'end_at',
                  'format' => ['datetime', 'php:Y-m-d H:i'],
                  'value' => function($m){ return $m->end_at ? $m->end_at : null; }
              ],
              ['class' => 'yii\grid\ActionColumn','template'=>'{view}'],
          ],
      ]); ?>
      <?php Pjax::end(); ?>
  </div>
  
