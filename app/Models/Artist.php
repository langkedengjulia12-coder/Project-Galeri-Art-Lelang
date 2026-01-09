<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'bio',
        'specialization',
        'image',
        'email',
        'phone',
    ];

    public function artworks()
    {
        return $this->hasMany(Artwork::class);
    }

    /**
     * Accessor: full image URL for artist
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->image)) {
                return route('storage.file', ['path' => $this->image]);
            }
            return asset('storage/' . $this->image);
        }
        return 'https://via.placeholder.com/300x300?text=' . urlencode($this->name ?? 'Artist');
    }
}
