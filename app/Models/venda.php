<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class venda extends Model
{
    public function peca(){
        return $this->hasMany(peca_servico::class, 'venda_id');
    }
}
