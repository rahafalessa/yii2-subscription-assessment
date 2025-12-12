<?php
 namespace app\controllers;
namespace app\modules\subscription\commands;

 
 use Yii;
 use yii\console\Controller;
 use app\modules\subscription\services\SubscriptionService;
 
 class TrialController extends Controller
 {
     /**
      * Console: convert expired trials to paid (run daily via cron)
      */
     public function actionConvert()
     {
         $svc = new SubscriptionService();
         $count = $svc->convertExpiredTrials();
         $this->stdout("Converted {$count} trial(s) to paid.\n");
     }
 }
 