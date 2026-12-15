<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\TreatmentSession;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'patients' => Patient::count(),
                'today' => Appointment::whereDate('starts_at', today())->where('status', 'scheduled')->count(),
                'sessions' => TreatmentSession::whereDate('session_date', today())->count(),
            ],
            'appointments' => Appointment::with('patient:id,name')->whereDate('starts_at', today())
                ->orderBy('starts_at')->get(),
            'canManageWebsite' => $request->user()->can('clinic.settings.manage'),
        ]);
    }
}
