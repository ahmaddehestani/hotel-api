<?php

namespace App\Models;

use App\Enums\FaqScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqBankItem extends Model
{
    use HasFactory;

    protected $fillable = ['scope', 'question', 'answer', 'is_active', 'sort_order'];

    protected $casts = ['scope' => FaqScope::class, 'is_active' => 'boolean', 'sort_order' => 'integer'];

    public function assignments(): HasMany
    {
        return $this->hasMany(FaqAssignment::class);
    }
}
