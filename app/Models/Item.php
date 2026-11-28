<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'type',
        'location',
        'incident_date',
        'status',
        'image',
        'storage_status',
        'storage_location',
        'holder_name',
        'recipient_name',
        'recipient_nim',
        'handover_officer',
        'handover_date',
        'handover_photo',
        'handover_notes',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'handover_date' => 'datetime',
        ];
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
}