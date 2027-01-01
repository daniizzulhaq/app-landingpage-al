<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FeaturedProduct extends Model
{
    use HasSlug;

    protected $fillable = ['judul', 'slug', 'foto', 'fotos', 'foto_titles', 'foto_captions', 'caption', 'isi', 'status', 'urutan', 'published_at'];

    protected function casts(): array
    {
        return ['fotos' => 'array', 'foto_titles' => 'array', 'foto_captions' => 'array', 'urutan' => 'integer', 'published_at' => 'datetime'];
    }

    public function photoPaths(): array
    {
        return array_values(array_unique(array_filter([$this->foto, ...($this->fotos ?? [])])));
    }

    public function activityPhotos(): array
    {
        return array_map(fn ($path) => [
            'path' => $path,
            'judul' => $this->foto_titles[$path] ?? '',
            'caption' => $this->foto_captions[$path] ?? '',
        ], $this->fotos ?? []);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderByDesc('published_at')->orderByDesc('id');
    }

    public function url(): string
    {
        return route('site.products.show', $this->slug);
    }

    public function excerpt(int $limit = 160): string
    {
        $text = trim(html_entity_decode(strip_tags((string) $this->isi)));
        if ($text === '') {
            $text = implode(' ', array_map(fn ($activity) => trim($activity['judul'].' '.$activity['caption']), $this->activityPhotos()));
        }

        return Str::limit($text, $limit);
    }
}
