<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Page;
use App\Models\Post;
use App\Services\RbziMedia;

class RbziController extends Controller
{
    public function index()
    {
        return view('site.rbzi.index', [
            'page' => Page::byKey('rb_zi'),
            'videoUrl' => RbziMedia::videoUrl(),
            'posterUrl' => RbziMedia::posterUrl(),
            'areas' => config('rbzi.areas'),
            'areaPages' => Page::whereIn('key', array_map(fn ($slug) => 'rb_'.str_replace('-', '_', $slug), array_keys(config('rbzi.areas'))))->get()->keyBy('key'),
            'posts' => Post::published()->whereNotNull('rb_bidang')->with(['unit', 'category'])->latestPublished()->limit(6)->get(),
            'documents' => Document::where('kategori', 'rb_zi')->orderByDesc('tahun')->orderByDesc('id')->paginate(9),
        ]);
    }

    public function area(string $bidang)
    {
        $area = config('rbzi.areas')[$bidang] ?? null;
        abort_unless($area, 404);

        return view('site.rbzi.area', [
            'area' => $area,
            'page' => Page::byKey('rb_'.str_replace('-', '_', $bidang)),
            'posts' => Post::published()->where('rb_bidang', $bidang)->with(['unit', 'category'])->latestPublished()->paginate(9),
        ]);
    }

    public function survey()
    {
        return view('site.rbzi.survey');
    }
}
