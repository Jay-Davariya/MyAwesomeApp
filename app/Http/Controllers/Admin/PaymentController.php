<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Payment::class, 'payment');
    }

    public function index()
    {
        $payments = Payment::with('member')->latest()->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $members = Member::active()->get();
        $selectedMember = $request->member_id ? Member::find($request->member_id) : null;
        
        return view('admin.payments.create', compact('members', 'selectedMember'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'      => ['required', 'exists:members,id'],
            'amount'         => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,online,card,upi'],
            'notes'          => ['nullable', 'string'],
        ]);

        $validated['paid_at'] = now();
        $validated['status']  = 'paid';

        Payment::create($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment of $' . number_format($validated['amount'], 2) . ' recorded successfully.');
    }

    public function edit(Payment $payment)
    {
        $members = Member::all();
        return view('admin.payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'member_id'      => ['required', 'exists:members,id'],
            'amount'         => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,online,card,upi'],
            'notes'          => ['nullable', 'string'],
        ]);

        $payment->update($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Transaction has been purged from the ledger.');
    }
}
