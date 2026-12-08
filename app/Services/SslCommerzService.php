<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SslCommerzService
{
    /** Create a payment session and return the gateway page URL. */
    public function createSession(Order $order): string
    {
        $response = Http::asForm()->post($this->url('/gwprocess/v4/api.php'), [
            ...$this->credentials(),
            'total_amount' => $order->total,
            'currency' => 'BDT',
            'tran_id' => $order->transaction_id,
            'success_url' => route('payment.success'),
            'fail_url' => route('payment.fail'),
            'cancel_url' => route('payment.cancel'),
            'cus_name' => $order->name,
            'cus_email' => $order->user->email,
            'cus_add1' => $order->address,
            'cus_city' => $order->city,
            'cus_country' => 'Bangladesh',
            'cus_phone' => $order->phone,
            'shipping_method' => 'NO',
            'product_name' => 'Order '.$order->transaction_id,
            'product_category' => 'general',
            'product_profile' => 'general',
        ])->throw();

        if ($response->json('status') !== 'SUCCESS') {
            throw new RuntimeException($response->json('failedreason') ?? 'Payment session was not created.');
        }

        return $response->json('GatewayPageURL');
    }

    /** Confirm with SSLCommerz that the payment really belongs to this order. */
    public function isValidPayment(Order $order, string $validationId): bool
    {
        $response = Http::get($this->url('/validator/api/validationserverAPI.php'), [
            ...$this->credentials(),
            'val_id' => $validationId,
            'format' => 'json',
        ])->throw();

        return in_array($response->json('status'), ['VALID', 'VALIDATED'], true)
            && $response->json('tran_id') === $order->transaction_id
            && (float) $response->json('currency_amount') === (float) $order->total;
    }

    private function credentials(): array
    {
        return [
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
        ];
    }

    private function url(string $path): string
    {
        return config('services.sslcommerz.base_url').$path;
    }
}
