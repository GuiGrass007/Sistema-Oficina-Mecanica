<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class os extends Model
{
    public function pecas(){
        return $this->hasMany(peca_servico::class, 'os_id');
    }
    
    public function veiculo(){
    return $this->belongsTo(veiculos::class, 'veiculo_id');
}

    public function funcionario(){
    return $this->belongsTo(funcionarios::class, 'funcionario_id');
}
}

