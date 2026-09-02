<?php

namespace App\Services\Payment;

use Razorpay\Api\Api;
use RuntimeException;

class RazorpayService
{
    protected Api $api;

    public function __construct()
    {
        $key = config('services.razorpay.key');
        $secret = config('services.razorpay.secret');

        if (empty($key) || empty($secret)) {
            throw new RuntimeException(
                'Razorpay credentials are not configured.'
            );
        }

        $this->api = new Api($key, $secret);
    }


    /**
     * Create Razorpay order.
     */
    public function createOrder(
        float $amount,
        string $receipt,
        array $notes = []
    ): object {

        if ($amount <= 0) {
            throw new RuntimeException(
                'Invalid Razorpay amount.'
            );
        }

        return $this->api->order->create([
            'receipt' => $receipt,

            /*
             * Razorpay amount is always in paise.
             */
            'amount' => (int) round($amount * 100),

            'currency' => 'INR',

            'notes' => $notes,
        ]);
    }


    /**
     * Verify Razorpay payment signature.
     */
    public function verifyPaymentSignature(
        string $razorpayOrderId,
        string $razorpayPaymentId,
        string $razorpaySignature
    ): bool {

        $this->api->utility->verifyPaymentSignature([
            'razorpay_order_id' => $razorpayOrderId,

            'razorpay_payment_id' => $razorpayPaymentId,

            'razorpay_signature' => $razorpaySignature,
        ]);

        return true;
    }


    /**
     * Fetch Razorpay payment.
     */
    public function fetchPayment(
        string $paymentId
    ): object {

        return $this->api
            ->payment
            ->fetch($paymentId);
    }


    /**
     * Fetch Razorpay order.
     */
    public function fetchOrder(
        string $orderId
    ): object {

        return $this->api
            ->order
            ->fetch($orderId);
    }
}
