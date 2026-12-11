<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Flutterwave (Rave) client.
 *
 * Adapted from kingflamez/laravelrave v4.2.1 (MIT License, (c) 2017 Oluwole Adebiyi),
 * which does not support Laravel 11 or later. Only the core methods are kept, and the
 * keys are read from config/rave.php so the existing RAVE_* environment variables still work.
 */
class Rave
{
    protected ?string $publicKey;

    protected ?string $secretKey;

    protected ?string $secretHash;

    protected string $baseUrl = 'https://api.flutterwave.com/v3';

    public function __construct()
    {
        $this->publicKey = config('rave.publicKey');
        $this->secretKey = config('rave.secretKey');
        $this->secretHash = config('rave.secretHash');
    }

    /**
     * Generate a unique transaction reference.
     */
    public function generateReference(?string $transactionPrefix = null): string
    {
        return ($transactionPrefix ?: 'flw').'_'.uniqid(time());
    }

    /**
     * Ask Flutterwave to start a payment.
     */
    public function initializePayment(array $data): ?array
    {
        return Http::withToken($this->secretKey)
            ->post($this->baseUrl.'/payments', $data)
            ->json();
    }

    /**
     * Read the transaction ID from Flutterwave's redirect.
     */
    public function getTransactionIDFromCallback()
    {
        $transactionID = request()->transaction_id;

        if (! $transactionID) {
            $transactionID = json_decode(request()->resp)->data->id;
        }

        return $transactionID;
    }

    /**
     * Ask Flutterwave to verify a transaction.
     */
    public function verifyTransaction($id): ?array
    {
        return Http::withToken($this->secretKey)
            ->get($this->baseUrl.'/transactions/'.$id.'/verify')
            ->json();
    }

    /**
     * Check that a webhook's verif-hash header matches the configured secret hash.
     */
    public function verifyWebhook(): bool
    {
        $signature = request()->header('verif-hash');

        return $signature && $this->secretHash && hash_equals($this->secretHash, $signature);
    }
}
