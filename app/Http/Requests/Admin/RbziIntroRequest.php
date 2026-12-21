<?php

namespace App\Http\Requests\Admin;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RbziIntroRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        $storedVideo = setting('rbzi_video_file');
        $needsUpload = $this->input('rbzi_video_source') === 'upload'
            && (! $storedVideo || ! Storage::disk('public')->exists($storedVideo) || $this->boolean('hapus_rbzi_video_file'));

        return [
            'rbzi_intro_eyebrow' => ['required', 'string', 'max:100'],
            'rbzi_intro_title' => ['required', 'string', 'max:200'],
            'isi' => ['nullable', 'string', 'max:100000'],
            'rbzi_video_source' => ['required', Rule::in(['url', 'upload', 'hidden'])],
            'rbzi_video_url' => ['nullable', 'url:http,https', 'max:2000'],
            'rbzi_video_poster' => ['nullable', 'url:http,https', 'max:2000'],
            'rbzi_video_file' => [$needsUpload ? 'required' : 'nullable', 'file', 'mimes:mp4,webm', 'max:51200'],
            'rbzi_poster_file' => ['nullable', ...self::IMAGE],
            'hapus_rbzi_video_file' => ['nullable', 'boolean'],
            'hapus_rbzi_poster_file' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['rbzi_intro_eyebrow' => 'label pengantar', 'rbzi_intro_title' => 'judul pengantar', 'rbzi_video_file' => 'video pengantar', 'rbzi_video_url' => 'tautan video', 'rbzi_video_poster' => 'tautan sampul', 'rbzi_poster_file' => 'gambar sampul'];
    }
}
