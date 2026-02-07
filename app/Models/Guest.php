<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'guest_category_id',
        'name',
        'phone',
        'email',
        'slug',
        'token',
        'qr_code_path',
        'max_guests',
        'rsvp_status',
        'confirmed_guests',
        'rsvp_at',
        'invitation_sent_at',
        'invitation_sent_via',
    ];

    protected $casts = [
        'rsvp_at' => 'datetime',
        'invitation_sent_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($guest) {
            if (empty($guest->slug)) {
                $guest->slug = Str::slug($guest->name . '-' . Str::random(8));
            }
            if (empty($guest->token)) {
                $guest->token = Str::uuid()->toString();
            }
        });
    }

    // Relationships
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GuestCategory::class, 'guest_category_id');
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class);
    }

    public function wishes()
    {
        return $this->hasMany(Wish::class);
    }

    // Accessors
    public function getInvitationUrlAttribute(): string
    {
        return url('/undangan/' . $this->invitation->slug . '/' . $this->slug);
    }

    public function getIsAttendedAttribute(): bool
    {
        return $this->attendance !== null;
    }

    public function getQrDataAttribute(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'token' => $this->token,
            'category' => $this->category?->name,
            'invitation_id' => $this->invitation_id,
        ];
    }
}
