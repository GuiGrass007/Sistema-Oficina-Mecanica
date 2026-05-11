<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cliente extends Model
{
    public function os(){
    return $this->hasManyThrough(
        \App\Models\os::class,
        \App\Models\veiculos::class,
        'cliente_id',
        'veiculo_id',
        'id',
        'id'
    );
    }
}
