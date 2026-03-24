<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carte extends Model
{
    use HasFactory;

    protected $fillable = ['numero_carte', 'date_expiration', 'stagiaire_id'];

    public function stagiaire()
    {
        return $this->belongsTo(Stagiaire::class);
    }
}
