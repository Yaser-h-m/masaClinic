<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $date = $request->validate(['date' => ['nullable', 'date_format:Y-m-d']])['date'] ?? now()->toDateString();
        $weekStart = Carbon::parse($date)->startOfWeek(Carbon::SUNDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SATURDAY);
        $weekAppointments = Appointment::with('patient:id,name,phone')
            ->whereBetween('starts_at', [$weekStart, $weekEnd])
            ->orderBy('starts_at')->get();

        return Inertia::render('clinic/Appointments/Index', [
            'appointments' => Appointment::with('patient:id,name,phone')
                ->whereDate('starts_at', $date)->orderBy('starts_at')->get(),
            'patients' => Patient::orderBy('name')->get(['id', 'name']),
            'date' => $date,
            'week' => collect(range(0, 6))->map(function (int $offset) use ($weekStart, $weekAppointments) {
                $day = $weekStart->copy()->addDays($offset);

                return [
                    'date' => $day->toDateString(),
                    'appointments' => $weekAppointments->filter(fn (Appointment $appointment) => $appointment->starts_at->toDateString() === $day->toDateString())->values(),
                ];
            }),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Appointment::create($request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'service' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]));

        return to_route('appointments.index', ['date' => $request->date('starts_at')->toDateString()])->with('success', 'Appointment booked.');
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', 'required', Rule::in(['scheduled', 'completed', 'cancelled'])],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['sometimes', 'nullable', 'date', 'after:starts_at'],
        ]);

        abort_if($data === [], 422);
        $appointment->update($data);

        if (isset($data['starts_at'])) {
            return to_route('appointments.index', ['date' => $appointment->starts_at->toDateString()])->with('success', 'Appointment rescheduled.');
        }

        return back()->with('success', 'Appointment updated.');
    }
}
