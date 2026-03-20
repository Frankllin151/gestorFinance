<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Despesas extends Model
{
    protected $fillable = [
        'name',
        'description',
        'valor_da_despesas',
        'user_id',
        'data',
    ];

    protected $casts = [
        'data' => 'date',
        'valor_da_despesas' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
