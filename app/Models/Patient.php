<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OutpatientCare;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nik',
        'birth_date',
        'gender',
        'address',
        'phone',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function outpatientCares()
    {
        return $this->hasMany(OutpatientCare::class);
    }
}