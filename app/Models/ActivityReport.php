<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUnit;
use App\Models\Concerns\HasApproval;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ActivityReport extends Model
{
    use BelongsToUnit, HasApproval, HasSlug;

    protected $fillable = ['judul', 'kategori', 'tanggal', 'lokasi', 'deskripsi', 'youtube_url'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'published_at' => 'datetime', 'photos' => 'array'];
    }

    public static function categories(): array
    {
        return collect(config('activities.groups'))->collapse()->all();
    }

    public function categoryLabel(): string
    {
        return self::categories()[$this->kategori] ?? $this->kategori;
    }

    public function scopeWithPhotos(Builder $query): Builder
    {
        return $query->whereNotNull('photos')->whereJsonLength('photos', '>', 0);
    }

    public function scopeWithVideo(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNotNull('video_path')->orWhereNotNull('youtube_url'));
    }

    public function embedUrl(): ?string
    {
        $id = youtube_id($this->youtube_url);

        return $id ? 'https://www.youtube-nocookie.com/embed/'.$id : null;
    }
}
