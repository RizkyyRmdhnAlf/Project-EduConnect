<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'location',
        'image',
        'status',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assistanceOffers(): HasMany
    {
        return $this->hasMany(AssistanceOffer::class);
    }

    public function needsAssistance(): bool
    {
        return in_array($this->status, ['Menunggu', 'Dalam Proses'], true);
    }
}
