<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_fr',
        'title_en',
        'description_fr',
        'description_en',
        'client_name',
        'image_path',
        'pdf_path',
        'status',
    ];
}
