<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FaqAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['faq_bank_item_id', 'owner_type', 'owner_id'];

    public function bankItem(): BelongsTo
    {
        return $this->belongsTo(FaqBankItem::class, 'faq_bank_item_id');
    }
}
