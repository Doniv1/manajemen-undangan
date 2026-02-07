<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gift extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'type',
        'bank_name',
        'account_number',
        'account_name',
        'logo',
        'address',
        'order',
    ];

    // Relationships
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    // Accessors
    public function getDisplayNameAttribute(): string
    {
        if ($this->type === 'address') {
            return 'Alamat Pengiriman';
        }
        return $this->bank_name . ' - ' . $this->account_name;
    }
}
