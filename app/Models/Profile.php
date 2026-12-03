<?php

namespace App\Models;

use App\Enums\CardStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'slug',
        'first_name',
        'last_name',
        'job_title',
        'department',
        'phone',
        'mobile',
        'whatsapp',
        'email',
        'photo_path',
        'bio',
        'linkedin',
        'facebook',
        'instagram',
        'website',
        'language',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }

    public function latestCard(): HasOne
    {
        return $this->hasOne(Card::class)->latestOfMany();
    }

    public function scans(): HasMany
    {
        return $this->hasMany(Scan::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return route('media.show', ['path' => $this->photo_path]);
    }

    /**
     * Vérifie si la carte publique doit être affichée.
     */
    public function isAccessible(): bool
    {
        if (! $this->is_active || ! $this->company?->is_active) {
            return false;
        }

        return $this->cards()
            ->where('status', CardStatus::ACTIVE->value)
            ->exists();
    }

    /**
     * Génère un slug unique difficilement devinable (ex: karim-ben-ali-7f3a).
     */
    public static function generateUniqueSlug(string $firstName, string $lastName): string
    {
        $base = Str::slug("{$firstName} {$lastName}") ?: 'profil';

        do {
            $slug = sprintf('%s-%s', Str::limit($base, 80, ''), Str::lower(Str::random(4)));
        } while (static::query()->where('slug', $slug)->exists());

        return $slug;
    }
}
