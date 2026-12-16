<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Категорія (напрям) подій. */
#[Fillable(['name', 'slug', 'code', 'description', 'color'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /** Події цієї категорії (1 : N). */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
}
