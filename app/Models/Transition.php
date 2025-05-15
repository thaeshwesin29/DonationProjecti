<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transition extends Model
{
    protected $guarded = false;

    public function withdraw(): BelongsTo
    {
        return $this->belongsTo(Withdraw::class, 'withdraw_id', 'id');
    }
}
