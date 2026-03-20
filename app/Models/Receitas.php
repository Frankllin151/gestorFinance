<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Type\Integer;

class Receitas extends Model
{
    protected $table  = "receitas";
    protected $fillable = [
        "name", 
        "description", 
        "user_id",
        "valor_da_receita", 
        "duracao_meses",
        "is_fixed",
        "data"
    ];

    protected $casts = [
        "valor_da_receita" => "integer",
        "duracao_meses" => "integer",
        "is_fixed" => "boolean",
        "data" => "date"
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    


}
