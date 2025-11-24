<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'paciente_id',
        'fecha',
        'hora',
        'hora_fin',
        'estado',
    ];

    protected $casts = [
        'fecha' => 'date',
        'hora' => 'datetime:H:i',
        'hora_fin' => 'datetime:H:i',  
    ];

    public function expedienteMedico()
    {
        return $this->hasOne(ExpedienteMedico::class, 'paciente_id', 'paciente_id');
    }
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function diagnostico()
    {
        return $this->hasOne(Diagnostico::class);
    }

}
