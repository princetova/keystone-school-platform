<?php

namespace App\Services;

use App\Models\User;
use App\Models\WebsiteContent;
use App\Models\WebsiteContentCategory;
use App\Models\WebsiteContentEvent;
use App\Models\WebsiteContentMedia;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class WebsitePublishingService
{
    /** @param array{title:string,excerpt?:string|null,body:string,category_id?:int|null,content_type?:string,event_starts_at?:string|null,event_ends_at?:string|null,event_location?:string|null} $data */
    public function create(User $actor, array $data): WebsiteContent
    {
        return DB::transaction(function () use ($actor, $data): WebsiteContent {
            $content = WebsiteContent::query()->create([
                'content_type' => $data['content_type'] ?? WebsiteContent::TYPE_SCHOOL_LIFE,
                'event_starts_at' => $this->eventTime($data['event_starts_at'] ?? null),
                'event_ends_at' => $this->eventTime($data['event_ends_at'] ?? null),
                'event_location' => $this->nullableTrim($data['event_location'] ?? null),
                'category_id' => $data['category_id'] ?? null,
                'title' => trim($data['title']),
                'slug' => $this->uniqueContentSlug($data['title']),
                'excerpt' => $this->nullableTrim($data['excerpt'] ?? null),
                'body' => trim($data['body']),
                'status' => WebsiteContent::STATUS_DRAFT,
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);
            $this->record($content, $actor, 'created', null, WebsiteContent::STATUS_DRAFT);

            return $content;
        });
    }

    /** @param array{title:string,excerpt?:string|null,body:string,category_id?:int|null,content_type?:string,event_starts_at?:string|null,event_ends_at?:string|null,event_location?:string|null} $data */
    public function update(User $actor, WebsiteContent $content, array $data): WebsiteContent
    {
        return DB::transaction(function () use ($actor, $content, $data): WebsiteContent {
            $content->update([
                'category_id' => $data['category_id'] ?? null,
                'event_starts_at' => $content->content_type === WebsiteContent::TYPE_EVENT ? $this->eventTime($data['event_starts_at'] ?? null) : null,
                'event_ends_at' => $content->content_type === WebsiteContent::TYPE_EVENT ? $this->eventTime($data['event_ends_at'] ?? null) : null,
                'event_location' => $content->content_type === WebsiteContent::TYPE_EVENT ? $this->nullableTrim($data['event_location'] ?? null) : null,
                'title' => trim($data['title']),
                'excerpt' => $this->nullableTrim($data['excerpt'] ?? null),
                'body' => trim($data['body']),
                'updated_by' => $actor->id,
            ]);
            $this->record($content, $actor, 'updated', $content->status, $content->status);

            return $content->refresh();
        });
    }

    public function publish(User $actor, WebsiteContent $content): WebsiteContent
    {
        return $this->transition($actor, $content, WebsiteContent::STATUS_PUBLISHED, 'published');
    }

    public function unpublish(User $actor, WebsiteContent $content): WebsiteContent
    {
        return $this->transition($actor, $content, WebsiteContent::STATUS_DRAFT, 'unpublished');
    }

    public function archive(User $actor, WebsiteContent $content): WebsiteContent
    {
        return $this->transition($actor, $content, WebsiteContent::STATUS_ARCHIVED, 'archived');
    }

    public function createCategory(string $name, string $contentType = WebsiteContent::TYPE_SCHOOL_LIFE): WebsiteContentCategory
    {
        return DB::transaction(function () use ($name, $contentType): WebsiteContentCategory {
            $name = trim($name);
            $base = Str::slug($name) ?: 'category';
            $slug = $base;
            $suffix = 2;
            while (WebsiteContentCategory::query()->where('content_type', $contentType)->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            return WebsiteContentCategory::query()->create([
                'content_type' => $contentType,
                'name' => $name,
                'slug' => $slug,
            ]);
        });
    }

    public function addMedia(User $actor, WebsiteContent $content, UploadedFile $file, string $role, string $altText): WebsiteContentMedia
    {
        return DB::transaction(function () use ($actor, $content, $file, $role, $altText): WebsiteContentMedia {
            if ($role === WebsiteContentMedia::ROLE_FEATURED) {
                $this->removeFeaturedMedia($content);
            }

            $extension = $file->extension() ?: 'bin';
            $path = $file->storeAs('website-content/'.$content->id, Str::uuid().'.'.$extension, 'local');
            if (! is_string($path)) {
                throw new RuntimeException('The media file could not be stored.');
            }

            $media = $content->media()->create([
                'role' => $role,
                'disk' => 'local',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => (string) $file->getMimeType(),
                'size_bytes' => $file->getSize(),
                'alt_text' => trim($altText),
                'sort_order' => (int) $content->media()->where('role', $role)->max('sort_order') + 1,
                'uploaded_by' => $actor->id,
            ]);
            $this->record($content, $actor, 'media_uploaded', $content->status, $content->status, ['media_id' => $media->id, 'role' => $role]);

            return $media;
        });
    }

    public function removeMedia(User $actor, WebsiteContent $content, WebsiteContentMedia $media): void
    {
        if ($media->website_content_id !== $content->id) {
            abort(404);
        }

        DB::transaction(function () use ($actor, $content, $media): void {
            Storage::disk($media->disk)->delete($media->path);
            $mediaId = $media->id;
            $role = $media->role;
            $media->delete();
            $this->record($content, $actor, 'media_removed', $content->status, $content->status, ['media_id' => $mediaId, 'role' => $role]);
        });
    }

    private function transition(User $actor, WebsiteContent $content, string $toStatus, string $action): WebsiteContent
    {
        return DB::transaction(function () use ($actor, $content, $toStatus, $action): WebsiteContent {
            $fromStatus = $content->status;
            $content->forceFill([
                'status' => $toStatus,
                'published_at' => $toStatus === WebsiteContent::STATUS_PUBLISHED ? now() : null,
                'archived_at' => $toStatus === WebsiteContent::STATUS_ARCHIVED ? now() : null,
                'updated_by' => $actor->id,
            ]);
            $content->save();
            $this->record($content, $actor, $action, $fromStatus, $toStatus);

            return $content->refresh();
        });
    }

    /** @param array<string, mixed>|null $context */
    private function record(WebsiteContent $content, User $actor, string $action, ?string $fromStatus, ?string $toStatus, ?array $context = null): void
    {
        WebsiteContentEvent::query()->create([
            'website_content_id' => $content->id,
            'actor_id' => $actor->id,
            'action' => $action,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'context' => $context,
        ]);
    }

    private function uniqueContentSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'school-life-story';
        $slug = $base;
        $suffix = 2;
        while (WebsiteContent::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    private function eventTime(?string $value): ?CarbonImmutable
    {
        return $value === null || $value === ''
            ? null
            : CarbonImmutable::parse($value, 'Africa/Lagos')->utc();
    }

    private function nullableTrim(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function removeFeaturedMedia(WebsiteContent $content): void
    {
        $content->media()->where('role', WebsiteContentMedia::ROLE_FEATURED)->get()->each(function (WebsiteContentMedia $media): void {
            Storage::disk($media->disk)->delete($media->path);
            $media->delete();
        });
    }
}
