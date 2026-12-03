<?php

namespace App\Models;

use App\Enums\ScanAction;
use App\Enums\ScanSource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Scan extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'profile_id',
        'source',
        'action',
        'user_agent',
        'device_type',
        'country',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'source' => ScanSource::class,
            'action' => ScanAction::class,
            'created_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
