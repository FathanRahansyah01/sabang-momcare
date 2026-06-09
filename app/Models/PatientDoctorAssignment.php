<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientDoctorAssignment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'assigned_at',
    ];

    public $timestamps = true;

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
