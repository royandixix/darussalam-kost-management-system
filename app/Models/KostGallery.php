<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class KostGallery extends Model
{
    protected $table = 'kost_galleries';

    protected $fillable = [
        'title',
        'file',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function photoUrl(): string
    {
        return Storage::disk('public')->url($this->file);
    }

    public function photoExists(): bool
    {
        return filled($this->file)
            && str_starts_with($this->file, 'kost-gallery/')
            && !str_contains($this->file, '..')
            && Storage::disk('public')->exists($this->file);
    }
}
