<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUpSchedule extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'consultation_id',
        'follow_up_date',
        'notes',
        'status',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }
}
