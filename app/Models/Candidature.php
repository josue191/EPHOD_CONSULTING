<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
        'offre_id',
        'nom',
        'email',
        'cv_path',
        'lettre_path',
    ];

    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }
}
