<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpedienteMedico extends Model
{
    use HasFactory;

    protected $table = 'expedientes_medicos';

    protected $fillable = [
        'paciente_id',
        'presion_arterial',
        'tipo_sangre',
        'peso',
        'altura',
        'alergias',
        'condiciones_medicas',
    ];

    protected $casts = [
        'alergias' => 'array',
        'condiciones_medicas' => 'array',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}
