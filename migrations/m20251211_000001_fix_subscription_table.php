 <?php
 use yii\db\Migration;
 
 class m20251211_000002_fix_subscription_columns extends Migration
 {
     public function safeUp()
     {
         $table = $this->db->schema->getTableSchema('{{%subscription}}', true);
 
         if ($table === null) {
             // table doesn't exist, create minimal safe table
             $this->createTable('{{%subscription}}', [
                 'id' => $this->primaryKey(),
                 'user_id' => $this->integer()->notNull(),
                 'plan_id' => $this->integer()->null(),
                 'type' => $this->string(32)->defaultValue('paid'),
                 'status' => $this->string(32)->defaultValue('active'),
                 'start_at' => $this->integer()->null(),
                 'end_at' => $this->integer()->null(),
                 'paid_at' => $this->integer()->null(),
                 'created_at' => $this->integer()->null(),
                 'updated_at' => $this->integer()->null(),
                 'cancelled_at' => $this->integer()->null(),
             ]);
             return;
         }
 
         // Add missing columns only if they don't exist
         $cols = array_keys($table->columns);
         $this->db->createCommand()->setSql('SET FOREIGN_KEY_CHECKS=0')->execute();
         if (!in_array('start_at', $cols)) {
             $this->addColumn('{{%subscription}}', 'start_at', $this->integer()->null());
         }
         if (!in_array('end_at', $cols)) {
             $this->addColumn('{{%subscription}}', 'end_at', $this->integer()->null());
         }
         if (!in_array('paid_at', $cols)) {
             $this->addColumn('{{%subscription}}', 'paid_at', $this->integer()->null());
         }
         if (!in_array('created_at', $cols)) {
             $this->addColumn('{{%subscription}}', 'created_at', $this->integer()->null());
         }
         if (!in_array('updated_at', $cols)) {
             $this->addColumn('{{%subscription}}', 'updated_at', $this->integer()->null());
         }
         if (!in_array('cancelled_at', $cols)) {
             $this->addColumn('{{%subscription}}', 'cancelled_at', $this->integer()->null());
         }
 
         // ensure index on user_id
         if (!$table->getColumn('user_id')) {
             // sanity: if user_id missing, skip index
         } else {
             $indexes = array_keys($table->getIndexes());
             if (!in_array('idx-subscription-user_id', $indexes)) {
                 $this->createIndex('idx-subscription-user_id', '{{%subscription}}', 'user_id');
             }
         }
         $this->db->createCommand()->setSql('SET FOREIGN_KEY_CHECKS=1')->execute();
     }
 
     public function safeDown()
     {
         // no-op to be safe; do not drop columns automatically
         return true;
     }
 }
 
