<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'need_id',
    'report_id',
    'volunteer_id',
    'recipient_id',
    'title',
    'help_type',
    'location',
    'offer_description',
    'supporting_info',
    'offer_status',
])]
class AssistanceOffer extends Model
{
    use HasFactory, HasUuids;

    public const STATUS_DIAJUKAN = 'Diajukan';

    public const STATUS_DALAM_PROSES = 'Dalam proses';

    public const STATUS_SELESAI = 'Selesai';

    public const STATUS_DITOLAK = 'Ditolak';

    public const STATUS_DIBATALKAN = 'Dibatalkan';

    /**
     * Get the learning need associated with this offer.
     */
    public function need(): BelongsTo
    {
        return $this->belongsTo(LearningNeed::class, 'need_id');
    }

    /**
     * Get the education report associated with this offer.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the volunteer who submitted this offer (`submits` in ERD).
     */
    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'volunteer_id');
    }

    /**
     * Get the user who accepted/received a standalone offer.
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * Determine whether this offer is a standalone offer (not tied to a report or need).
     */
    public function isStandalone(): bool
    {
        return $this->report_id === null && $this->need_id === null;
    }

    /**
     * Determine whether the given user can accept/claim this standalone offer.
     */
    public function canBeAcceptedBy(?User $user): bool
    {
        if (! ($user instanceof User)) {
            return false;
        }

        if (! $this->isStandalone()) {
            return false;
        }

        if ($this->offer_status !== self::STATUS_DIAJUKAN || $this->recipient_id !== null) {
            return false;
        }

        if ((string) $this->volunteer_id === (string) $user->getKey()) {
            return false;
        }

        return $user->hasRole('pelajar', 'pengelola', 'admin');
    }

    /**
     * Get the list of allowed next statuses for the given user.
     *
     * @return list<string>
     */
    public function allowedTransitionsFor(?User $user): array
    {
        if (! ($user instanceof User)) {
            return [];
        }

        $isVolunteerOwner = (string) $this->volunteer_id === (string) $user->getKey();
        $isRecipient = $this->recipient_id !== null && (string) $this->recipient_id === (string) $user->getKey();
        $canManageReport = $this->report?->canBeManagedBy($user) ?? $user->hasRole('admin');

        $transitions = [];

        if ($this->isStandalone()) {
            if ($isVolunteerOwner) {
                if ($this->offer_status === self::STATUS_DIAJUKAN) {
                    $transitions[] = self::STATUS_DIBATALKAN;
                } elseif ($this->offer_status === self::STATUS_DALAM_PROSES) {
                    $transitions = array_merge($transitions, [self::STATUS_SELESAI, self::STATUS_DIBATALKAN]);
                }
            }

            if ($isRecipient || $user->hasRole('admin')) {
                if ($this->offer_status === self::STATUS_DALAM_PROSES) {
                    $transitions = array_merge($transitions, [self::STATUS_SELESAI, self::STATUS_DIBATALKAN]);
                }
            }

            return array_values(array_unique($transitions));
        }

        if ($canManageReport) {
            if ($this->offer_status === self::STATUS_DIAJUKAN) {
                $transitions = array_merge($transitions, [self::STATUS_DALAM_PROSES, self::STATUS_DITOLAK]);
            } elseif ($this->offer_status === self::STATUS_DALAM_PROSES) {
                $transitions = array_merge($transitions, [self::STATUS_SELESAI, self::STATUS_DITOLAK]);
            }
        }

        if ($isVolunteerOwner) {
            if ($this->offer_status === self::STATUS_DIAJUKAN) {
                $transitions[] = self::STATUS_DIBATALKAN;
            } elseif ($this->offer_status === self::STATUS_DALAM_PROSES) {
                $transitions = array_merge($transitions, [self::STATUS_SELESAI, self::STATUS_DIBATALKAN]);
            }
        }

        return array_values(array_unique($transitions));
    }
}
