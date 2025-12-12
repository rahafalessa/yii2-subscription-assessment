<?php

class SubscriptionCest
{
    /**
     * Test: user cannot view another user's subscription
     */
    public function testOwnerCannotViewOthersSubscriptions(\FunctionalTester $I)
    {
        // login as user ID 2
        $I->amLoggedInAs(2);

        // try to view subscription ID 10 (belongs to user 3)
        $I->amOnPage(['/subscription/view', 'id' => 10]);

        // Expect forbidden
        $I->seeResponseCodeIs(403);
    }

    /**
     * Test: N+1 fix - count SQL queries and ensure < 6
     */
    public function testIndexNoNPlusOne(\FunctionalTester $I)
    {
        \Yii::$app->db->enableProfiling = true;
        \Yii::$app->db->enableLogging = true;

        // login (admin or valid owner)
        $I->amLoggedInAs(1);

        // Clear old messages
        \Yii::getLogger()->flush(true);

        \Yii::beginProfile('subs', __METHOD__);

        // Load subscriptions index
        $I->amOnPage(['/subscription/index']);

        \Yii::endProfile('subs', __METHOD__);

        // Count executed queries
        $messages = \Yii::getLogger()->messages;
        $queryCount = 0;

        foreach ($messages as $m) {
            if ($m[1] === \yii\log\Logger::LEVEL_INFO && strpos($m[0], 'Query') !== false) {
                $queryCount++;
            }
        }

        // Expect very small number even if 1000 rows exist
        \PHPUnit\Framework\Assert::assertLessThanOrEqual(
            6,
            $queryCount,
            "Too many DB queries: {$queryCount}"
        );
    }
}
