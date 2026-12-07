<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    /** @use HasFactory<\Database\Factories\MenuItemFactory> */
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'price', 'is_available'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * Looks for public/images/menu/{item-name-slug}.{jpg|jpeg|png|webp}
     * Returns its URL, or null if there is no image (the card then stays grey).
     */
    public function getImageUrlAttribute(): ?string
    {
        $slug = Str::slug($this->name);

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = "images/menu/{$slug}.{$ext}";

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }
}
