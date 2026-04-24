<?php

namespace App\Http\Controllers\Api\Admin\Gym;

use App\Http\Controllers\Controller;
use App\Http\Resources\Gym\PaymentResource;
use App\Models\Payment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaymentController extends Controller
{
    use ApiResponse;
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->authorizeResource(Payment::class);
    }
    public function index()
    {
        $payments = Payment::with('member')->latest()->paginate(20);
        return $this->successResponse(PaymentResource::collection($payments));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'      => ['required', 'exists:members,id'],
            'amount'         => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,online,card,upi'],
            'notes'          => ['nullable', 'string'],
        ]);

        $member = \App\Models\Member::findOrFail($validated['member_id']);
        $validated['gym_id'] = $member->gym_id;

        $validated['paid_at'] = now();
        $validated['status']  = 'paid';

        $payment = Payment::create($validated);

        return $this->successResponse(new PaymentResource($payment), __('Payment recorded successfully.'), 201);
    }

    public function show(Payment $payment)
    {
        return $this->successResponse(new PaymentResource($payment->load('member')));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount'         => ['sometimes', 'required', 'numeric', 'min:0'],
            'payment_method' => ['sometimes', 'required', 'in:cash,online,card,upi'],
            'notes'          => ['nullable', 'string'],
            'status'         => ['sometimes', 'required', 'in:paid,pending,failed'],
        ]);

        $payment->update($validated);

        return $this->successResponse(new PaymentResource($payment->load('member')), __('Payment updated successfully.'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return $this->successResponse(null, __('Payment record removed.'), Response::HTTP_NO_CONTENT);
    }
}
