<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InpatientCare extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'disease_id',
        'admission_date',
        'discharge_date',
        'room_number',
        'notes',
        'total_cost',
    ];

    protected $casts = [
        'admission_date' => 'date',
        'discharge_date' => 'date',
        'total_cost' => 'decimal:2',
    ];

    // Relasi ke tabel patients
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Relasi ke tabel doctors
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // Relasi ke tabel diseases
    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }
}  