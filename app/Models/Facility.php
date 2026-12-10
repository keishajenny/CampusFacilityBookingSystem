<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_UNAVAILABLE = 'unavailable';

    protected $fillable = [
        'name',
        'location',
        'capacity',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    /**
     * Bookings of this facility.
     * The Booking model is created by the Booking Management module,
     * so this relation is only usable after that module is merged.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Colour theme used by the UI, guessed from the facility name.
     */
    public function getThemeAttribute(): string
    {
        $name = strtolower($this->name);

        return match (true) {
            str_contains($name, 'auditorium'), str_contains($name, 'hall') => 'violet',
            str_contains($name, 'lab') => 'teal',
            str_contains($name, 'meeting') => 'amber',
            str_contains($name, 'class') => 'sky',
            default => 'indigo',
        };
    }

    /**
     * Emoji icon shown on facility cards.
     */
    public function getIconAttribute(): string
    {
        return match ($this->theme) {
            'violet' => '🏛️',
            'teal' => '🔬',
            'amber' => '🤝',
            'sky' => '📚',
            default => '🏢',
        };
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function scopeSearch($query, ?string $keyword)
    {
        return $query->when($keyword, function ($q) use ($keyword) {
            $q->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('location', 'like', "%{$keyword}%");
            });
        });
    }
}
