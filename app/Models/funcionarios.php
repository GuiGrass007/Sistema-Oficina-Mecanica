<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class funcionarios extends Model
{
    public function os(){
    return $this->hasMany(\App\Models\os::class, 'funcionario_id');
    }
}
