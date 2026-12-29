<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'tier',
        'total_spent',
        'total_visits',
        'notes',
        'branch_id',
    ];

    protected $casts = [
        'birthday'    => 'date',
        'total_spent' => 'decimal:2',
    ];

    // ─── Relations ────────────────────────────────────────────────
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // public function loyaltyLogs()
    // {
    //     return $this->hasMany(ClientLoyaltyLog::class);
    // }

    // ─── Seuils de classement ─────────────────────────────────────
    public static array $tierThresholds = [
        'bronze' => 0,
        'silver' => 50_000,   // 50 000 FCFA
        'gold'   => 150_000,  // 150 000 FCFA
        'vip'    => 500_000,  // 500 000 FCFA
    ];

    /**
     * Recalcule le tier selon total_spent et journalise si changement.
     */
    public function recalculateTier(?Sale $sale = null): void
    {
        $newTier = 'bronze';
        foreach (self::$tierThresholds as $tier => $threshold) {
            if ($this->total_spent >= $threshold) {
                $newTier = $tier;
            }
        }

        if ($newTier !== $this->tier) {
            $this->loyaltyLogs()->create([
                'sale_id'  => $sale?->id,
                'event'    => 'tier_upgrade',
                'old_tier' => $this->tier,
                'new_tier' => $newTier,
                'amount'   => $sale?->total_amount ?? 0,
                'note'     => "Passage de {$this->tier} à {$newTier}",
            ]);
            $this->tier = $newTier;
            $this->save();
        }
    }

    // ─── Téléphone ────────────────────────────────────────────────
    /** Chiffres significatifs : « +227 90 11 22 33 », « 0022790112233 » et « 90112233 » sont un même numéro. */
    public static function phoneKey(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        $digits = preg_replace('/^00/', '', $digits);

        return strlen($digits) === 11 && str_starts_with($digits, '227') ? substr($digits, 3) : $digits;
    }

    /** 8 à 15 chiffres, avec éventuellement « + », espaces, points, tirets ou parenthèses. */
    public static function isValidPhone(?string $phone): bool
    {
        $count = strlen(preg_replace('/\D/', '', (string) $phone));

        return $count >= 8 && $count <= 15 && preg_match('/^\+?[\d\s().\-\/]+$/', trim((string) $phone)) === 1;
    }

    /** Fiche déjà enregistrée avec ce numéro : celle du même nom en priorité, sinon la plus ancienne. */
    public static function findByPhone(string $phone, ?string $name = null): ?self
    {
        $key = self::phoneKey($phone);
        if (strlen($key) < 8) {
            return null;
        }

        $matches = self::where('phone', 'like', '%' . implode('%', str_split($key)) . '%')
            ->orderBy('id')->get()
            ->filter(fn (self $c) => self::phoneKey($c->phone) === $key);

        $lower = mb_strtolower(trim((string) $name));

        return $matches->first(fn (self $c) => mb_strtolower(trim($c->name)) === $lower) ?? $matches->first();
    }

    // ─── Accesseurs ───────────────────────────────────────────────
    public function getTierBadgeAttribute(): string
    {
        return match ($this->tier) {
            'silver' => '🥈 Silver',
            'gold'   => '🥇 Gold',
            'vip'    => '💎 VIP',
            default  => '🥉 Bronze',
        };
    }
    public function recomputeTotals(): void
    {
    $this->update([
        'total_spent'  => $this->sales()->sum('total_amount'),
        'total_visits' => $this->sales()->count(),
    ]);
}
}
