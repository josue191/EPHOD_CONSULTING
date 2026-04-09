<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    use HasFactory;

    protected $fillable = [
        'position_fr',
        'position_en',
        'description_fr',
        'description_en',
        'contract_type',
        'deadline',
    ];
}
