<?php

namespace app\commands;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // Remove old data
        $auth->removeAll();

        // Create roles
        $admin = $auth->createRole('admin');
        $auth->add($admin);

        $user = $auth->createRole('user');
        $auth->add($user);

        // Create permissions
        $createTrial = $auth->createPermission('createTrial');
        $createTrial->description = 'Create trial subscription';
        $auth->add($createTrial);

        $viewSubscriptions = $auth->createPermission('viewSubscriptions');
        $viewSubscriptions->description = 'View subscriptions';
        $auth->add($viewSubscriptions);

        // Assign permissions
        $auth->addChild($admin, $createTrial);
        $auth->addChild($admin, $viewSubscriptions);

        $auth->addChild($user, $viewSubscriptions);

        echo "RBAC initialized successfully.\n";
    }
}
