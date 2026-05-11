<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class veiculos extends Model
{
    public function cliente()
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'cliente_id');
    }

    public function os(){
    return $this->hasMany(\App\Models\os::class, 'veiculo_id');
    }
}
