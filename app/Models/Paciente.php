<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dni',
        'fecha_nacimiento',
        'sexo',
        'telefono',
        'telefono_emergencia',
        'contacto_emergencia',
        'direccion',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];
    // Calcular edad dinámicamente
    public function getEdadAttribute()
    {
        return Carbon::parse($this->fecha_nacimiento)->age;
    }

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function expedienteMedico()
    {
        return $this->hasOne(ExpedienteMedico::class);
    }

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function diagnosticos()
    {
        return $this->hasMany(Diagnostico::class);
    }

}
