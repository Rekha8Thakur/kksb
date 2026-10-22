<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'client_avatar',
        'client_company',
        'client_role',
        'feedback',
        'video_path',
        'video_url',
        'video_platform',
        'thumbnail_path',
        'rating',
        'order',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'rating' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Scope active testimonials.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if testimonial has a video attached.
     */
    public function hasVideo(): bool
    {
        return !empty($this->video_path) || !empty($this->video_url);
    }

    /**
     * Get the video stream URL (local file or external URL).
     */
    public function getVideoSrcAttribute(): ?string
    {
        if (!empty($this->video_path)) {
            return asset($this->video_path);
        }

        return $this->video_url;
    }

    /**
     * Get the poster image for video card.
     */
    public function getPosterUrlAttribute(): ?string
    {
        if (!empty($this->thumbnail_path)) {
            return asset($this->thumbnail_path);
        }

        if (!empty($this->client_avatar)) {
            return asset($this->client_avatar);
        }

        return null;
    }
}
