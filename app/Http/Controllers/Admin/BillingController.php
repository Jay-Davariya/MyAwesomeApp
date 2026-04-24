<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;

class BillingController extends Controller
{
    private $razorpayApi;

    public function __construct()
    {
        $this->razorpayApi = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    /**
     * Display billing and pricing options.
     */
    public function index()
    {
        $gym = auth()->user()->gym;
        
        $plans = [
            'basic' => [
                'name'     => 'Basic Plan',
                'price'    => 299,
                'features' => ['Up to 100 Members', 'Attendance Tracking', 'Email Reminders'],
            ],
            'pro' => [
                'name'     => 'Pro Plan',
                'price'    => 499,
                'features' => ['Unlimited Members', 'WhatsApp Reminders', 'Revenue Analytics', 'Priority Support'],
            ],
        ];

        return view('admin.billing.index', compact('gym', 'plans'));
    }

    /**
     * Create a Razorpay Order.
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'plan' => 'required|in:basic,pro',
        ]);

        $prices = [
            'basic' => 299,
            'pro'   => 499,
        ];

        try {
            $order = $this->razorpayApi->order->create([
                'receipt'         => 'gym_' . auth()->user()->gym_id . '_' . time(),
                'amount'          => $prices[$request->plan] * 100, // in paise
                'currency'        => 'INR',
                'payment_capture' => 1 // Auto capture
            ]);

            return response()->json([
                'order_id' => $order['id'],
                'amount'   => $order['amount'],
                'key'      => config('services.razorpay.key'),
            ]);
        } catch (\Exception $e) {
            Log::error('Razorpay Order Error: ' . $e->getMessage());
            return response()->json(['error' => 'Could not create payment order.'], 500);
        }
    }

    /**
     * Verify Payment Signature and update subscription.
     */
    public function verifyPayment(Request $request)
    {
        $input = $request->all();

        try {
            $attributes = [
                'razorpay_order_id'   => $input['razorpay_order_id'],
                'razorpay_payment_id' => $input['razorpay_payment_id'],
                'razorpay_signature'  => $input['razorpay_signature']
            ];

            $this->razorpayApi->utility->verifyPaymentSignature($attributes);

            // Update Gym Subscription
            $gym = auth()->user()->gym;
            $newEndsAt = now()->addDays(30);
            
            // If already active, extend from current end date
            if ($gym->subscription_ends_at && $gym->subscription_ends_at->isFuture()) {
                $newEndsAt = $gym->subscription_ends_at->addDays(30);
            }

            $gym->update([
                'plan'                 => $request->plan,
                'subscription_ends_at' => $newEndsAt,
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Razorpay Verification Error: ' . $e->getMessage());
            return response()->json(['error' => 'Payment verification failed.'], 400);
        }
    }
}
