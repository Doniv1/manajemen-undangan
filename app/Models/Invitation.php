<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'slug',
        'status',
        // Mempelai Pria
        'groom_name',
        'groom_father',
        'groom_mother',
        'groom_photo',
        'groom_instagram',
        // Mempelai Wanita
        'bride_name',
        'bride_father',
        'bride_mother',
        'bride_photo',
        'bride_instagram',
        // Akad
        'akad_date',
        'akad_time_start',
        'akad_time_end',
        'akad_location_name',
        'akad_location_address',
        'akad_location_maps_url',
        'akad_location_maps_embed',
        'akad_timezone',
        // Resepsi
        'resepsi_date',
        'resepsi_time_start',
        'resepsi_time_end',
        'resepsi_location_name',
        'resepsi_location_address',
        'resepsi_location_maps_url',
        'resepsi_location_maps_embed',
        'resepsi_timezone',
        // Countdown
        'countdown_date',
        'countdown_title',
        // Musik
        'music_url',
        'music_autoplay',
        // Quote
        'quote_text',
        'quote_source',
        // Theme
        'theme_color',
        'font_family',
    ];

    protected $casts = [
        'akad_date' => 'date',
        'resepsi_date' => 'date',
        'countdown_date' => 'datetime',
        'music_autoplay' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invitation) {
            if (empty($invitation->slug)) {
                $invitation->slug = Str::slug($invitation->groom_name . '-' . $invitation->bride_name . '-' . Str::random(6));
            }
        });

        static::updating(function ($invitation) {
            if ($invitation->isDirty(['groom_name', 'bride_name'])) {
                $invitation->slug = Str::slug($invitation->groom_name . '-' . $invitation->bride_name . '-' . Str::random(6));
            }
        });
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function guestCategories(): HasMany
    {
        return $this->hasMany(GuestCategory::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class)->orderBy('order');
    }

    public function gifts(): HasMany
    {
        return $this->hasMany(Gift::class)->orderBy('order');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    // Accessors
    public function getCoupleNameAttribute(): string
    {
        return $this->groom_name . ' & ' . $this->bride_name;
    }

    // Statistics
    public function getTotalGuestsAttribute(): int
    {
        return $this->guests()->count();
    }

    public function getAttendedGuestsAttribute(): int
    {
        return $this->attendances()->count();
    }

    public function getAttendancePercentageAttribute(): float
    {
        $total = $this->total_guests;
        if ($total === 0) return 0;
        return round(($this->attended_guests / $total) * 100, 1);
    }
}
