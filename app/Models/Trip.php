<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_leader_id', 'title', 'slug', 'destination', 'location',
        'price', 'quota', 'duration', 'description', 'itinerary',
        'facilities', 'meeting_point', 'thumbnail', 'type', 'status',
        'is_featured', 'is_bestseller', 'has_promo', 'promo_price',
    ];

    protected $casts = [
        'itinerary'    => 'array',
        'facilities'   => 'array',
        'is_featured'  => 'boolean',
        'is_bestseller' => 'boolean',
        'has_promo'    => 'boolean',
        'price'        => 'decimal:2',
        'promo_price'  => 'decimal:2',
    ];

    // Relationships
    public function tourLeader()
    {
        return $this->belongsTo(User::class, 'tour_leader_id');
    }

    public function departures()
    {
        return $this->hasMany(TripDeparture::class)->orderBy('departure_date');
    }

    public function upcomingDepartures()
    {
        return $this->hasMany(TripDeparture::class)
            ->where('departure_date', '>=', now())
            ->where('status', 'open')
            ->orderBy('departure_date');
    }

    public function images()
    {
        return $this->hasMany(TripImage::class)->orderBy('order');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function allReviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function documentations()
    {
        return $this->hasMany(TripDocumentation::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBestseller($query)
    {
        return $query->where('is_bestseller', true);
    }

    // Accessors
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return str_starts_with($this->thumbnail, 'http')
                ? $this->thumbnail
                : asset('storage/' . $this->thumbnail);
        }
        return asset('images/trip-placeholder.jpg');
    }

    public function getDisplayPriceAttribute(): string
    {
        $price = $this->has_promo && $this->promo_price ? $this->promo_price : $this->price;
        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isWishlistedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->wishlists()->where('user_id', $user->id)->exists();
    }
}
