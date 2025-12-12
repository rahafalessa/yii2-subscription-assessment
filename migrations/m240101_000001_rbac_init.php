<?php

use yii\db\Migration;

class m240101_000001_rbac_init extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        if ($auth->getRole('admin') === null) {
            $admin = $auth->createRole('admin');
            $auth->add($admin);
        }

        if ($auth->getRole('user') === null) {
            $user = $auth->createRole('user');
            $auth->add($user);
        }

        if (!$auth->getAssignments()[1] ?? null) {
            $auth->assign($auth->getRole('admin'), 1);
        }
    }

    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    }
}
