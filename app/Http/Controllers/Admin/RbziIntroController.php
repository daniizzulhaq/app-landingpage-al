<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RbziIntroRequest;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ImageService;
use App\Services\RbziMedia;
use App\Support\Html;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RbziIntroController extends Controller
{
    public function edit()
    {
        return view('admin.rbzi.intro', [
            'page' => Page::byKey('rb_zi'),
            'videoUrl' => RbziMedia::videoUrl(),
            'posterUrl' => RbziMedia::posterUrl(),
        ]);
    }

    public function update(RbziIntroRequest $request, ImageService $images)
    {
        $previousVideo = setting('rbzi_video_file');
        $previousPoster = setting('rbzi_poster_file');
        $video = $previousVideo;
        $poster = $previousPoster;
        if ($request->boolean('hapus_rbzi_video_file')) {
            $video = null;
        }
        if ($request->boolean('hapus_rbzi_poster_file')) {
            $poster = null;
        }
        if ($request->hasFile('rbzi_video_file')) {
            $video = $request->file('rbzi_video_file')->store('rbzi/videos', 'public');
        }
        if ($request->hasFile('rbzi_poster_file')) {
            $poster = $images->store($request->file('rbzi_poster_file'), 'rbzi/posters');
        }

        DB::transaction(function () use ($request, $video, $poster) {
            Page::updateOrCreate(['key' => 'rb_zi'], ['judul' => 'Reformasi Birokrasi / Zona Integritas', 'isi' => Html::clean($request->validated('isi'))]);
            foreach (['rbzi_intro_eyebrow', 'rbzi_intro_title', 'rbzi_video_source', 'rbzi_video_url', 'rbzi_video_poster'] as $key) {
                Setting::put($key, $request->validated($key));
            }
            Setting::put('rbzi_video_file', $video);
            Setting::put('rbzi_poster_file', $poster);
        });
        if ($previousVideo && $previousVideo !== $video) {
            Storage::disk('public')->delete($previousVideo);
        }
        if ($previousPoster && $previousPoster !== $poster) {
            $images->delete($previousPoster);
        }

        return redirect()->route('admin.rbzi.edit')->with('success', 'Pengantar dan video RB/ZI berhasil diperbarui.');
    }
}
