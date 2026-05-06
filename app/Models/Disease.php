<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OutpatientCare;
use App\Models\InpatientCare;

class Disease extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
    ];

    public function outpatientCares()
    {
        return $this->hasMany(OutpatientCare::class);
    }

    public function inpatientCares()
    {
        return $this->hasMany(InpatientCare::class);
    }
}