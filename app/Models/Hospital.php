<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Hospital extends Model
{
    use HasFactory;

    protected $table = 'hospitales';
    protected $primaryKey = 'id_hospital';

    protected $fillable = ['id_clinica', 'nombre', 'telefono', 'direccion', 'correo', 'contrasenia', 'responsable'];

    // Relación con Clinica (muchos a uno)
    public function clinica()
    {
        return $this->belongsTo(Clinica::class, 'id_clinica', 'id_clinica');
    }

    // Un hospital puede tener muchos encargados
    public function encargados()
    {
        return $this->hasMany(Encargado::class, 'id_hospital', 'id_hospital');
    }

    // Un hospital puede tener muchos laboratorios
    public function laboratorios()
    {
        return $this->hasMany(Laboratorio::class, 'id_hospital', 'id_hospital');
    }
}
