<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipamento extends Model
{ 
    protected $table = 'equipamentos';

    protected $fillable = [
        'nome', 
        'fabricante',
        'processador',
        'memoria_ram',
        'armazenamento',
        'cor',
        'quantidade_estoque',
        'estoque_minimo_alerta',
        'tipos_equipamentos_id',
        'image'
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoEquipamento::class, 'tipos_equipamentos_id');
    }

    
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}