<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class RbziMedia
{
    public static function videoUrl(): ?string
    {
        return match (setting('rbzi_video_source', 'url')) {
            'hidden' => null,
            'upload' => self::uploadedUrl(setting('rbzi_video_file')),
            default => setting('rbzi_video_url', config('rbzi.video_url')),
        };
    }

    public static function posterUrl(): ?string
    {
        return self::uploadedUrl(setting('rbzi_poster_file'))
            ?: setting('rbzi_video_poster', config('rbzi.video_poster'));
    }

    private static function uploadedUrl(?string $path): ?string
    {
        return $path && Storage::disk('public')->exists($path) ? media_url($path) : null;
    }
}
