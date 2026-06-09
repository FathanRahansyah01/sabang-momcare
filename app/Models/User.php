<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    public function monitoringRecords()
    {
        return $this->hasMany(MonitoringRecord::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'patient_id');
    }

    public function followUpSchedulesAsPatient()
    {
        return $this->hasMany(FollowUpSchedule::class, 'patient_id');
    }

    public function followUpSchedulesAsDoctor()
    {
        return $this->hasMany(FollowUpSchedule::class, 'doctor_id');
    }

    public function assignedDoctors()
    {
        return $this->belongsToMany(User::class, 'patient_doctor_assignments', 'patient_id', 'doctor_id')
            ->withPivot('assigned_at');
    }

    public function assignedPatients()
    {
        return $this->belongsToMany(User::class, 'patient_doctor_assignments', 'doctor_id', 'patient_id')
            ->withPivot('assigned_at');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
