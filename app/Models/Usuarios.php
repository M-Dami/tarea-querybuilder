<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pedidos;

class Usuarios extends Model
{
    // Para crear fabricas a partir de este modelo.
    use HasFactory;

    // Definir los campos que tiene la tabla
    protected $fillable = ['nombre', 'correo', 'telefono'];

    // Para ocultar campos al momento de hacer una consulta
    // y no se muestren en el JSON de respuesta.
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    // Relacion uno a muchos con Pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedidos::class, 'user_id', 'id');
    }
}
