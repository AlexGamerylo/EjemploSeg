<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Persona registrada con sus intereses.
 */
class Persona extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'email'];

    /**
     * Intereses de la persona (relación muchos a muchos por la tabla interes_persona).
     */
    public function intereses()
    {
        return $this->belongsToMany(Interes::class);
    }
}
