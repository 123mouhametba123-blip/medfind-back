<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pharmacy extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'address', 'neighborhood', 'city', 'phone',
        'latitude', 'longitude', 'is_approved',
    ];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function dutyPeriods(): HasMany
    {
        return $this->hasMany(DutyPeriod::class);
    }

    // Vrai si la pharmacie est de garde maintenant
    public function isOnDutyNow(): bool
    {
        $maintenant = now();

        // Si les périodes sont déjà chargées, on évite une requête supplémentaire
        if ($this->relationLoaded('dutyPeriods')) {
            foreach ($this->dutyPeriods as $periode) {
                if ($periode->starts_at <= $maintenant && $periode->ends_at >= $maintenant) {
                    return true;
                }
            }
            return false;
        }

        return $this->dutyPeriods()
            ->where('starts_at', '<=', $maintenant)
            ->where('ends_at', '>=', $maintenant)
            ->exists();
    }

    // Transforme le téléphone en numéro WhatsApp sénégalais : 221 + 9 chiffres
    public function whatsappNumber(): ?string
    {
        if ($this->phone == null || $this->phone == '') {
            return null;
        }

        // On garde uniquement les chiffres
        $digits = preg_replace('/\D/', '', $this->phone);

        // On retire l'indicatif s'il est déjà présent
        if (str_starts_with($digits, '00221')) {
            $local = substr($digits, 5);
        } elseif (str_starts_with($digits, '221')) {
            $local = substr($digits, 3);
        } else {
            $local = $digits;
        }

        // On retire un éventuel 0 initial (ex : 0771234567)
        if (str_starts_with($local, '0')) {
            $local = substr($local, 1);
        }

        // Un numéro sénégalais valide a 9 chiffres
        if (strlen($local) != 9) {
            return null;
        }

        return '221' . $local;
    }
}
