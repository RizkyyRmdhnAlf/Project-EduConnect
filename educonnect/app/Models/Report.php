<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    public const STATUS_MENUNGGU = 'Menunggu';

    public const STATUS_DALAM_PROSES = 'Dalam Proses';

    public const STATUS_SELESAI = 'Selesai';

    public const STATUS_DITOLAK = 'Ditolak';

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
        return in_array($this->status, [self::STATUS_MENUNGGU, self::STATUS_DALAM_PROSES], true);
    }

    /**
     * Determine whether the given user can manage this report and its incoming offers.
     */
    public function canBeManagedBy(?User $user): bool
    {
        if (! ($user instanceof User)) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        return $this->reporter_id !== null && (string) $this->reporter_id === (string) $user->getKey();
    }

    /**
     * Synchronize the report's overall status based on its assistance offers.
     */
    public function syncStatusFromOffers(): void
    {
        if ($this->status === self::STATUS_DITOLAK) {
            return;
        }

        $statuses = $this->assistanceOffers()->pluck('offer_status');

        $nextStatus = $this->status;

        if ($statuses->contains(AssistanceOffer::STATUS_SELESAI)) {
            $nextStatus = self::STATUS_SELESAI;
        } elseif ($statuses->contains(AssistanceOffer::STATUS_DALAM_PROSES)) {
            $nextStatus = self::STATUS_DALAM_PROSES;
        } elseif ($this->status === self::STATUS_DALAM_PROSES) {
            $nextStatus = self::STATUS_MENUNGGU;
        }

        if ($nextStatus !== $this->status) {
            $this->forceFill(['status' => $nextStatus])->save();
        }
    }
}
