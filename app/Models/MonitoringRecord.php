<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringRecord extends Model
{
    /** @use HasFactory<\Database\Factories\MonitoringRecordFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pregnancy_age',
        'weight',
        'blood_pressure',
        'complaints',
        'examination_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
