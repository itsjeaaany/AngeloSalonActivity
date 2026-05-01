<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('service', 'payment')->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services = Service::all();
        return view('appointments.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email',
            'appointment_date' => [
                'required',
                'date_format:Y-m-d\TH:i',
                Rule::unique('appointments', 'appointment_date'),
            ],
        ]);

        $serviceIds = array_values(array_filter($validated['service_ids']));
        $primaryServiceId = $serviceIds[0];
        $services = Service::whereIn('id', $serviceIds)->get();
        $totalAmount = $services->sum('price');

        $appointment = Appointment::create([
            'service_id' => $primaryServiceId,
            'service_ids' => $serviceIds,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'appointment_date' => $validated['appointment_date'],
            'status' => 'pending',
        ]);

        Payment::create([
            'appointment_id' => $appointment->id,
            'amount' => $totalAmount,
            'status' => 'unpaid',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment created successfully!');
    }

    public function edit(Appointment $appointment)
    {
        $services = Service::all();
        return view('appointments.edit', compact('appointment', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email',
            'appointment_date' => [
                'required',
                'date_format:Y-m-d\TH:i',
                Rule::unique('appointments', 'appointment_date')->ignore($appointment->id),
            ],
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $serviceIds = array_values(array_filter($validated['service_ids']));
        $primaryServiceId = $serviceIds[0];

        $appointment->update([
            'service_id' => $primaryServiceId,
            'service_ids' => $serviceIds,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'appointment_date' => $validated['appointment_date'],
            'status' => $validated['status'],
        ]);

        $serviceTotal = Service::whereIn('id', $serviceIds)->sum('price');
        if ($appointment->payment) {
            $appointment->payment->update(['amount' => $serviceTotal]);
        }

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully!');
    }
}
