<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'year',
        'origin',
        'material',
        'dimensions',
        'collection_number',
        'category',
    ];

    /**
     * Accessor: full image URL for collection
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->image)) {
                return route('storage.file', ['path' => $this->image]);
            }
            return asset('storage/' . $this->image);
        }
        return 'https://via.placeholder.com/600x400?text=' . urlencode($this->title ?? 'Collection');
    }
}