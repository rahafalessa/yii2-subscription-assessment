<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        $admin = $auth->createRole('admin');
        $user  = $auth->createRole('user');

        $auth->add($admin);
        $auth->add($user);

        // assign id=1 as admin
        $auth->assign($admin, 1);

        echo "RBAC initialized\n";
    }
}
