<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    use HasFactory;

    protected $fillable = [
        'cita_id',
        'paciente_id',
        'doctor_id',
        'padecimiento',
        'receta',
        'dosis',
        'recomendaciones',
        'observaciones',
    ];

    // Relación con la cita
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    // Relación con el paciente
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    // Relación con el doctor
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
