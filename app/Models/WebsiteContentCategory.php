<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['content_type', 'name', 'slug'])]
class WebsiteContentCategory extends Model
{
    /** @return HasMany<WebsiteContent, $this> */
    public function contents(): HasMany
    {
        return $this->hasMany(WebsiteContent::class, 'category_id');
    }
}
