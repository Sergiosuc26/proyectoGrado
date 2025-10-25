<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    protected $table = 'documento';
    protected $primaryKey = 'id_documento';

    protected $fillable = ['nombre', 'documento'];

    // Un documento puede estar relacionado con muchos laboratorios
    public function laboratorios()
    {
        return $this->hasMany(Laboratorio::class, 'id_documento', 'id_documento');
    }
}
