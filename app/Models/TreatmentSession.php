<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TreatmentSession extends Model
{
    use HasFactory;

    protected $fillable = ['patient_id', 'appointment_id', 'area_treated', 'session_date', 'settings', 'notes', 'follow_up_date'];

    protected function casts(): array
    {
        return ['session_date' => 'date', 'follow_up_date' => 'date'];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
