<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'image_path',
        'caption',
        'category',
        'order',
    ];

    // Relationships
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    // Accessors
    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}
