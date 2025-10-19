<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Usuarios;

class Pedidos extends Model
{
    use HasFactory;
    // Definir los campos que tiene la tabla
    protected $fillable = ['producto', 'cantidad', 'total', 'user_id'];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuarios::class, 'user_id', 'id');
    }
}
