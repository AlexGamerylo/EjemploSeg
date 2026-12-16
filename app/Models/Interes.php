<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Interés que pueden tener varias personas.
 */
class Interes extends Model
{
    use HasFactory;

    // Laravel pluraliza en inglés y buscaría la tabla "interes"
    protected $table = 'intereses';

    protected $fillable = ['nombre', 'descripcion'];

    /**
     * Personas que tienen este interés (relación muchos a muchos).
     */
    public function personas()
    {
        return $this->belongsToMany(Persona::class);
    }
}
