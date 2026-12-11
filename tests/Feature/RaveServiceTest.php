<?php

namespace Tests\Feature;

use App\Facades\Rave;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RaveServiceTest extends TestCase
{
    public function test_verify_transaction_calls_flutterwave_with_the_secret_key(): void
    {
        config(['rave.secretKey' => 'FLWSECK_TEST-123']);
        $this->app->forgetInstance(\App\Services\Rave::class);
        Rave::clearResolvedInstances();

        Http::fake([
            'api.flutterwave.com/v3/transactions/42/verify' => Http::response(['status' => 'success', 'data' => ['id' => 42]]),
        ]);

        $result = Rave::verifyTransaction(42);

        $this->assertSame('success', $result['status']);
        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer FLWSECK_TEST-123'));
    }

    public function test_webhook_is_only_trusted_with_the_matching_hash(): void
    {
        config(['rave.secretHash' => 'my-hash']);
        $this->app->forgetInstance(\App\Services\Rave::class);
        Rave::clearResolvedInstances();

        $this->app['request']->headers->set('verif-hash', 'wrong');
        $this->assertFalse(Rave::verifyWebhook());

        $this->app['request']->headers->set('verif-hash', 'my-hash');
        $this->assertTrue(Rave::verifyWebhook());
    }
}
