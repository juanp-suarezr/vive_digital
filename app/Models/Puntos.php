<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puntos extends Model
{
    use HasFactory;


    protected $table = 'puntos_vivedigital';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'direccion',
        'sector',
        'code',
        'identificador_politicas',
        'id_user',
    ];

    public function usuario()
    {
        return $this->hasOne(User::class, 'id', 'id_user');
    }

    public function perfil()
    {
        return $this->hasOne(Perfil::class, 'id_punto', 'id');
    }

    public function scopeActivos($query)
    {
        return $query->whereDoesntHave('usuario', function ($q) {
            $q->where('estado', 'Bloqueado');
        });
    }

    // Definir la relación inversa con Ofertas
    public function ofertas()
    {
        return $this->hasMany(Ofertas::class, 'id_puntos', 'id');
    }

    public function registros()
    {
        return $this->hasMany(Registro::class, 'id_puntos', 'id');
    }

    public function satisfacciones()
    {
        return $this->hasMany(Satisfaccion::class, 'id_punto', 'id');
    }

    public function eventos()
    {
        return $this->hasMany(Eventos::class, 'id_puntos', 'id');
    }

    public function inscripciones()
    {
        return $this->hasManyThrough(
            Inscripciones::class,
            Ofertas::class,
            'id_puntos',
            'id_oferta',
            'id',
            'id'
        );
    }
}
