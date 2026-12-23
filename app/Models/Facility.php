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


    /**
     * Image filename shared by the facility list, detail and booking pages.
     * The image files are stored in public/images/facilities.
     */
    public function getImageAttribute(): ?string
    {
        $name = strtolower($this->name);

        return match (true) {
            str_contains($name, 'classroom') => 'classroom-201.png',
            str_contains($name, 'network') => 'network-lab.png',
            str_contains($name, 'computer') => 'computer-lab-1.png',
            str_contains($name, 'auditorium'),
            str_contains($name, 'hall') => 'main-auditorium.png',
            str_contains($name, 'meeting') && str_contains($name, '2') => 'meeting-room-2.png',
            str_contains($name, 'meeting') => 'meeting-room-1.png',
            default => null,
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
