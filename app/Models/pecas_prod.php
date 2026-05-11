<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pecas_prod extends Model
{
    public function fornecedor()
    {
        return $this->belongsTo(\App\Models\Fornecedores::class, 'fornecedor_id');
    }
}
