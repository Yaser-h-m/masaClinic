<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TreatmentSessionController extends Controller
{
    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $data = $request->validate([
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'area_treated' => ['required', 'string', 'max:255'],
            'session_date' => ['required', 'date'],
            'settings' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'follow_up_date' => ['nullable', 'date', 'after_or_equal:session_date'],
        ]);

        if (! empty($data['appointment_id'])) {
            abort_unless(Appointment::whereKey($data['appointment_id'])->whereBelongsTo($patient)->exists(), 422);
        }

        $patient->treatmentSessions()->create($data);

        return back()->with('success', 'Treatment session recorded.');
    }
}
