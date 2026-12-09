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
    ];

    public function usuario()
    {
        return $this->hasOne(User::class, 'id', 'id_user');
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
}
