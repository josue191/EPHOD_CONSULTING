<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'poste_fr',
        'poste_en',
        'bio_fr',
        'bio_en',
        'photo_path',
        'linkedin_url',
    ];
}
