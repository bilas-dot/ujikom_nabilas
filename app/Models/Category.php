<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            $category->slug = static::generateUniqueSlug($category->slug ?? $category->name);
        });

        static::updating(function (Category $category) {
            if ($category->isDirty('name') || $category->isDirty('slug')) {
                $base = $category->slug ?: $category->name;
                $category->slug = static::generateUniqueSlug($base, $category->id);
            }
        });
    }

    protected static function generateUniqueSlug(?string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value ?? Str::random(6)) ?: 'kategori';
        $slug = $base;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function albums()
    {
        return $this->hasMany(Album::class);
    }
}
