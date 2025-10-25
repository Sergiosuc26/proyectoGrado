<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Laboratorio extends Model
{
    use HasFactory;

    protected $table = 'laboratorios';
    protected $primaryKey = 'id_laboratorio';

    protected $fillable = ['id_hospital', 'fecha_de_ingreso', 'fecha_de_entrega', 'estado', 'id_documento', 'Aprobado'];

    // Relación con Hospital (muchos a uno)
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'id_hospital', 'id_hospital');
    }

    // Relación con Documento (muchos a uno, opcional)
    public function documento()
    {
        return $this->belongsTo(Documento::class, 'id_documento', 'id_documento');
    }
}
