<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria; // 👈 FALTAVA ISSO

class Ferramenta extends Model
{
    protected $fillable = [
        'nome',
        'material',
        'tensao',
        'setor',
        'quantidade',
        'categoria_id',
        'image',
    ];

    // Relacionamento com Categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}