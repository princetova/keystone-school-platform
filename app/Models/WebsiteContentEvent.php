<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['website_content_id', 'actor_id', 'action', 'from_status', 'to_status', 'context'])]
class WebsiteContentEvent extends Model
{
    public const UPDATED_AT = null;

    /** @return BelongsTo<WebsiteContent, $this> */
    public function content(): BelongsTo
    {
        return $this->belongsTo(WebsiteContent::class, 'website_content_id');
    }

    /** @return BelongsTo<User, $this> */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    protected function casts(): array
    {
        return ['context' => 'array'];
    }
}
