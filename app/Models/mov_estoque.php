<?php
/*O que seria de mim sem você, Gemini*/
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mov_estoque extends Model
{
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'os_id',
        'tipo',
        'quantidade',
        'data'
    ];
}