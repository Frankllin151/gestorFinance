<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModeloDistribuicao extends Model
{
    protected $table = "modelo_distribuicaos";
    protected $fillable = [
        "despesas", 
        "qualidade_de_vida",
        "reserva", 
        "data", 
        "user_id"
    ];

    protected $casts = [
         "despesas" => "integer", 
        "qualidade_de_vida" => "integer",
        "reserva" => "integer", 
        "data" => "date"
    ];

    public function user() : BelongsTo
    {
     return $this->belongsTo(User::class);
    }
}
