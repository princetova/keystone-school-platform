<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['website_content_id', 'role', 'disk', 'path', 'original_name', 'mime_type', 'size_bytes', 'alt_text', 'sort_order', 'uploaded_by'])]
class WebsiteContentMedia extends Model
{
    public const ROLE_FEATURED = 'featured';

    public const ROLE_GALLERY = 'gallery';

    /** @return BelongsTo<WebsiteContent, $this> */
    public function content(): BelongsTo
    {
        return $this->belongsTo(WebsiteContent::class, 'website_content_id');
    }
}
