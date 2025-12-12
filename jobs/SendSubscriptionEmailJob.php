<?php

namespace app\jobs;

 use Yii;
 use yii\base\BaseObject;
 use yii\queue\JobInterface;
 use app\modules\subscription\models\Subscription;
 
 class SendSubscriptionEmailJob extends BaseObject implements JobInterface
 {
     public $subscriptionId;
 
     public function execute($queue)
     {
         $sub = Subscription::findOne($this->subscriptionId);
         if (!$sub) {
             return;
         }
 
         $user = $sub->user;
         if (!$user) {
             return;
         }
 
         try {
             Yii::$app->mailer->compose()
                 ->setTo($user->email)
                 ->setSubject('Subscription converted to paid')
                 ->setTextBody("Your subscription #{$sub->id} was converted to paid on " . date('Y-m-d H:i:s', $sub->paid_at))
                 ->send();
         } catch (\Exception $e) {
             Yii::error("Failed to send subscription email: " . $e->getMessage());
         }
     }
 }
