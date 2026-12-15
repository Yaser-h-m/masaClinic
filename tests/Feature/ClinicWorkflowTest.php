<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\TreatmentSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_view_patient_records(): void
    {
        $this->get(route('patients.index'))->assertRedirect(route('login'));
    }

    public function test_staff_can_create_and_update_patient_records(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('patients.store'), [
            'name' => 'Amina Patient',
            'phone' => '0501234567',
            'email' => 'amina@example.com',
        ])->assertRedirect(route('patients.index'));

        $patient = Patient::firstOrFail();

        $this->patch(route('patients.update', $patient), [
            'name' => 'Amina Updated',
            'phone' => '0501234567',
            'email' => 'amina@example.com',
            'date_of_birth' => null,
            'notes' => 'Prefers evening appointments.',
        ])->assertRedirect();

        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'name' => 'Amina Updated']);
    }

    public function test_staff_can_book_appointment_and_record_treatment_session(): void
    {
        $this->actingAs(User::factory()->create());
        $patient = Patient::create(['name' => 'Amina Patient']);
        $startsAt = now()->addDay()->setTime(10, 0);

        $this->post(route('appointments.store'), [
            'patient_id' => $patient->id,
            'service' => 'Laser hair removal',
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $startsAt->copy()->addMinutes(30)->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('appointments.index', ['date' => $startsAt->toDateString()]));

        $appointment = Appointment::firstOrFail();
        $rescheduledAt = $startsAt->copy()->addHour();
        $this->patch(route('appointments.update', $appointment), [
            'starts_at' => $rescheduledAt->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('appointments.index', ['date' => $rescheduledAt->toDateString()]));
        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'starts_at' => $rescheduledAt->format('Y-m-d H:i:s')]);

        $this->patch(route('appointments.update', $appointment), ['status' => 'completed'])->assertRedirect();

        $this->post(route('patients.treatment-sessions.store', $patient), [
            'appointment_id' => $appointment->id,
            'area_treated' => 'Lower legs',
            'session_date' => $startsAt->toDateString(),
            'settings' => 'Level 4',
            'notes' => 'Tolerated well.',
            'follow_up_date' => $startsAt->copy()->addWeeks(6)->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'completed']);
        $this->assertDatabaseHas('treatment_sessions', [
            'patient_id' => $patient->id,
            'appointment_id' => $appointment->id,
            'area_treated' => 'Lower legs',
        ]);
    }

    public function test_treatment_session_cannot_reference_another_patients_appointment(): void
    {
        $this->actingAs(User::factory()->create());
        $patient = Patient::create(['name' => 'Patient One']);
        $otherPatient = Patient::create(['name' => 'Patient Two']);
        $appointment = Appointment::create([
            'patient_id' => $otherPatient->id,
            'service' => 'Laser',
            'starts_at' => now()->addDay(),
        ]);

        $this->post(route('patients.treatment-sessions.store', $patient), [
            'appointment_id' => $appointment->id,
            'area_treated' => 'Face',
            'session_date' => now()->toDateString(),
        ])->assertStatus(422);

        $this->assertSame(0, TreatmentSession::count());
    }
}
