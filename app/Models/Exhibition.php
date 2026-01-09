<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'start_date',
        'end_date',
        'image',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class, 'artwork_exhibition');
    }

    /**
     * Accessor: full image URL for exhibition
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->image)) {
                return route('storage.file', ['path' => $this->image]);
            }
            return asset('storage/' . $this->image);
        }
        return 'https://via.placeholder.com/800x400?text=' . urlencode($this->title ?? 'Exhibition');
    }
}
