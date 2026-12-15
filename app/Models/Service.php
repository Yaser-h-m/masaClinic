<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        return str_starts_with($this->image_path, '/')
            ? $this->image_path
            : Storage::disk('public')->url($this->image_path);
    }

    public function deleteImage(?string $path = null): void
    {
        $path ??= $this->image_path;

        if (! str_starts_with($path, '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
