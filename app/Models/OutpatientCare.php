<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutpatientCare extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'disease_id',
        'check_in_date',
        'symptoms',
        'diagnosis',
        'treatment',
        'cost',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'cost' => 'decimal:2',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }
}