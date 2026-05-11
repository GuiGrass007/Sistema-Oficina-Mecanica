<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peca_servico extends Model
{
    protected $fillable = [
        'os_id', 
        'produto_id', 
        'quantidade', 
        'valor_unitario'
    ];

    public function produto(){
        return $this->belongsTo(\App\Models\pecas_prod::class, 'produto_id');
    }
}
