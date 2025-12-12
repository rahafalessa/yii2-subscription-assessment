 <?php 
 use app\modules\subscription\services\SubscriptionService;
 use app\modules\subscription\models\Subscription;
 
 class SubscriptionServiceTest extends \PHPUnit\Framework\TestCase
 {
     public function testConvertExpiredTrials()
     {
         $svc = new SubscriptionService();
         $sub = $svc->createTrial(1, 1);
         $this->assertInstanceOf(Subscription::class, $sub);
 
         // force expiry
         $sub->end_at = time() - 10;
         $this->assertTrue($sub->save(false));
 
         $count = $svc->convertExpiredTrials();
         $this->assertGreaterThanOrEqual(1, $count);
 
         $fresh = Subscription::findOne($sub->id);
         $this->assertEquals('paid', $fresh->type);
         $this->assertNotNull($fresh->paid_at);
     }
 }