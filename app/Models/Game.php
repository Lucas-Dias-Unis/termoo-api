<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Game extends Model
{
    use HasUuids;

    protected $fillable = [
        'palavra_secreta',
        'tentativas_restantes',
        'venceu'
    ];
}