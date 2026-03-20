<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
class Investimento extends Model
{
    protected $table = "investimentos";
    protected $fillable = [
        "nome_do_investimento",
        "valor_de_reserva", 
        "user_id",
        "porcetagem_de_valorizacao"
    ];

    protected $casts = [
        "valor_de_reserva" => "integer", 
        "porcetagem_de_valorizacao" => "integer"
    ];


    public function user(): BelongsTo
    {
     return $this->belongsTo(User::class);
    }
}
