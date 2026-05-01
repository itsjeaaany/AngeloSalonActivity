<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('appointment.service')->get();
        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:unpaid,paid,failed,refunded',
            'payment_method' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date_format:Y-m-d\TH:i',
            'notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'paid' && !$validated['payment_date']) {
            $validated['payment_date'] = now();
        }

        $payment->update($validated);

        // Update appointment status to confirmed when payment is paid
        if ($validated['status'] === 'paid') {
            $payment->appointment->update(['status' => 'confirmed']);
        }

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment record deleted successfully!');
    }

    public function markAsPaid(Payment $payment)
    {
        $payment->update([
            'status' => 'paid',
            'payment_date' => now(),
            'payment_method' => $payment->payment_method ?? 'Cash'
        ]);

        $payment->appointment->update(['status' => 'confirmed']);

        return redirect()->back()->with('success', 'Payment confirmed as paid!');
    }

    public function markAsUnpaid(Payment $payment)
    {
        $payment->update(['status' => 'unpaid']);

        return redirect()->back()->with('success', 'Payment marked as unpaid!');
    }
}
