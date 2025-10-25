<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encargado extends Model
{
    use HasFactory;

    protected $table = 'encargados';
    protected $primaryKey = 'ci';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['ci', 'nombre', 'telefono', 'descripcion', 'id_hospital'];

    // Relación con Hospital (muchos a uno)
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'id_hospital', 'id_hospital');
    }
}
