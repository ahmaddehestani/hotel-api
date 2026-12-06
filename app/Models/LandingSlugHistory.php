<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LandingSlugHistory extends Model
{
    use HasFactory;

    protected $fillable = ['landing_id', 'slug'];

    public function landing(): BelongsTo
    {
        return $this->belongsTo(Landing::class);
    }
}
