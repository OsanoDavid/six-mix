<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
            'user_id',
            'title',
            'category',
            'description',
            'activity_date',
            'location',
            'image_path',
            'image_paths',
            'attachment_path',
            'attachment_name',
            'is_featured',
        ];

    protected function casts(): array
    {
        return [
            'image_paths' => 'array',
        ];
    }

    public function getImagesAttribute(): array
    {
        $paths = $this->image_paths ?? [];

        if ($this->image_path && !in_array($this->image_path, $paths, true)) {
            array_unshift($paths, $this->image_path);
        }

        return $paths;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}