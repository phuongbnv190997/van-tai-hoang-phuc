<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $fillable = [
        'title',
        'category',
        'category_label',
        'client',
        'location',
        'duration',
        'image_url',
        'image_path',
        'summary',
        'scope',
        'result',
        'sort_order',
    ];

    public function getDisplayImageAttribute(): string
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::url($this->image_path);
        }

        return $this->image_url ?: 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1000&q=80';
    }
}