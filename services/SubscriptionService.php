<?php

namespace app\services;

use app\models\Subscription;
use DateTime;

class SubscriptionService
{
    const TRIAL_DAYS = 7;

    /**
     * Creates a trial subscription for a user
     */
    public function createTrial($userId, $planId)
    {
        $subscription = new Subscription();
        $subscription->user_id = $userId;
        $subscription->plan_id = $planId;
        $subscription->type = 'trial';
        $subscription->status = 'active';

        // Calculate end date
        $trialEnd = new DateTime();
        $trialEnd->modify('+' . self::TRIAL_DAYS . ' days');
        $subscription->trial_end_at = $trialEnd->format('Y-m-d H:i:s');

        if (!$subscription->save()) {
            return ['success' => false, 'errors' => $subscription->getErrors()];
        }

        return ['success' => true, 'subscription' => $subscription];
    }
}