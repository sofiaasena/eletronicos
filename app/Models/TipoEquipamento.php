<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEquipamento extends Model
{
   
    protected $table = 'tipos_equipamentos';

    protected $fillable = ['name'];
}