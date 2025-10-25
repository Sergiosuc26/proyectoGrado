<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinica extends Model
{
    use HasFactory;

    protected $table = 'clinica';
    protected $primaryKey = 'id_clinica';

    protected $fillable = ['nombre', 'descripcion', 'direccion', 'telefono'];

    // Una clínica puede tener muchos usuarios
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_clinica', 'id_clinica');
    }

    // Una clínica puede tener muchos hospitales
    public function hospitales()
    {
        return $this->hasMany(Hospital::class, 'id_clinica', 'id_clinica');
    }
}
