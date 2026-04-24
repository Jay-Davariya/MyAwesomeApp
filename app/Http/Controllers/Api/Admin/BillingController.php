<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\GymSubscriptionResource;
use App\Http\Resources\Admin\PricingPlanResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;

class BillingController extends Controller
{
    use ApiResponse;
    private $razorpayApi;

    public function __construct()
    {
        $this->razorpayApi = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    /**
     * Get pricing plans and current subscription status.
     */
    public function index(): JsonResponse
    {
        $gym = auth()->user()->gym;
        
        $plans = [
            [
                'id'       => 'basic',
                'name'     => 'Basic Plan',
                'price'    => 299,
                'currency' => 'INR',
                'features' => ['Up to 100 Members', 'Attendance Tracking', 'Email Reminders'],
            ],
            [
                'id'       => 'pro',
                'name'     => 'Pro Plan',
                'price'    => 499,
                'currency' => 'INR',
                'features' => ['Unlimited Members', 'WhatsApp Reminders', 'Revenue Analytics', 'Priority Support'],
            ],
        ];

        return $this->successResponse([
            'gym'   => new GymSubscriptionResource($gym),
            'plans' => PricingPlanResource::collection($plans)
        ]);
    }

    /**
     * Create Razorpay Order via API.
     */
    public function createOrder(Request $request): JsonResponse
    {
        $request->validate(['plan' => 'required|in:basic,pro']);

        $prices = ['basic' => 299, 'pro' => 499];

        try {
            $order = $this->razorpayApi->order->create([
                'receipt'         => 'api_gym_' . auth()->user()->gym_id . '_' . time(),
                'amount'          => $prices[$request->plan] * 100,
                'currency'        => 'INR',
                'payment_capture' => 1
            ]);

            return $this->successResponse([
                'order_id' => $order['id'],
                'amount'   => $order['amount'],
                'key'      => config('services.razorpay.key'),
            ], __('Order created successfully.'));
        } catch (\Exception $e) {
            Log::error('API Razorpay Order Error: ' . $e->getMessage());
            return $this->errorResponse(__('Could not create order.'), 500);
        }
    }

    /**
     * Verify Payment via API.
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $request->validate([
            'razorpay_order_id'   => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature'  => 'required',
            'plan'                => 'required|in:basic,pro'
        ]);

        try {
            $attributes = [
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature
            ];

            $this->razorpayApi->utility->verifyPaymentSignature($attributes);

            $gym = auth()->user()->gym;
            $newEndsAt = now()->addDays(30);

            if ($gym->subscription_ends_at && $gym->subscription_ends_at->isFuture()) {
                $newEndsAt = $gym->subscription_ends_at->addDays(30);
            }

            $gym->update([
                'plan'                 => $request->plan,
                'subscription_ends_at' => $newEndsAt,
            ]);

            return $this->successResponse(
                new GymSubscriptionResource($gym->fresh()),
                __('Subscription upgraded successfully.')
            );
        } catch (\Exception $e) {
            return $this->errorResponse(__('Payment verification failed.'), 400);
        }
    }
}
