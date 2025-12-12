<?php
namespace app\modules\subscription\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
 use yii\db\Expression;
 
 /**
  * Subscription AR for subscription module.
  *
  * Columns expected (id, user_id, plan_id, type, status, start_at, end_at, paid_at,
  * created_at, updated_at, cancelled_at)
  */


 class Subscription extends ActiveRecord
 {
     public $start_at;
     public $end_at;   

     public static function tableName()
     {
         return '{{%subscription}}';
     }
 
     public function rules()
     {
         return [
             [['user_id', 'plan_id'], 'integer'],
             [['type', 'status'], 'string', 'max' => 32],
             [['start_at', 'end_at', 'paid_at', 'cancelled_at', 'created_at', 'updated_at'], 'integer'],
         ];
     }
 
     public function behaviors()
     {
         return [
             [
                 'class' => TimestampBehavior::class,
                 'createdAtAttribute' => 'created_at',
                 'updatedAtAttribute' => 'updated_at',
                 // store integer unix timestamps
                 'value' => function () { return time(); },
             ],
         ];
     }
 
     /**********************
      * Relations
      **********************/
     public function getUser()
     {
         // adjust namespace to your app's user model if different
         return $this->hasOne(\app\models\User::class, ['id' => 'user_id']);
     }
 
     public function getPlan()
     {
         return $this->hasOne(\app\models\Plan::class, ['id' => 'plan_id']);
     }
 
     /**********************
      * Scopes / Helpers
      **********************/
     public static function findTrials()
     {
         return static::find()->andWhere(['type' => 'trial', 'status' => 'active']);
     }
 
     public static function findExpiredTrials()
     {
         return static::findTrials()->andWhere(['<', 'end_at', time()]);
     }
 
     public function isOwner($userId = null)
     {
         if ($userId === null) {
             $userId = Yii::$app->user->id;
         }
         return (int)$this->user_id === (int)$userId;
     }
 
     /**
      * Mark this subscription as paid.
      */
     public function markPaid()
     {
         $this->type = 'paid';
         $this->status = 'active';
         $this->paid_at = time();
         return $this->save(false, ['type','status','paid_at','updated_at']);
     }
 }
 
