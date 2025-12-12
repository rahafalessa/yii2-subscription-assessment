<?php
 namespace app\modules\subscription\services;
 
 use Yii;
 use app\modules\subscription\models\Subscription;
 use app\jobs\SendSubscriptionEmailJob;
 
 class SubscriptionService
 {
     /**
      * Create a trial subscription for 7 days.
      *
      * @return Subscription|null
      */
     public function createTrial(int $userId, int $planId)
     {
         $sub = new Subscription();
         $sub->user_id = $userId;
         $sub->plan_id = $planId;
         $sub->type = 'trial';
         $sub->status = 'active';
         $sub->start_at = time();
         $sub->end_at = strtotime(' 7 days', $sub->start_at);
 
         return $sub->save() ? $sub : null;
     }
 
     /**
      * Convert expired trials to paid and enqueue notification jobs.
      *
      * @return int number of converted subscriptions
      */
     public function convertExpiredTrials(): int
     {
         $rows = Subscription::findExpiredTrials()->all();
         $count = 0;
         foreach ($rows as $sub) {
             // Skip cancelled or already changed by concurrent process
             if ($sub->status !== 'active' || $sub->type !== 'trial') {
                 continue;
             }
 
             $ok = $sub->markPaid();
             if ($ok) {
                 $count  ;
                 // push email job to queue
                 if (Yii::$app->has('queue')) {
                     Yii::$app->queue->push(new SendSubscriptionEmailJob([
                         'subscriptionId' => $sub->id,
                     ]));
                 }
             }
         }
         return $count;
     }
 }
 