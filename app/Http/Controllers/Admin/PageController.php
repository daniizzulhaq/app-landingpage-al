<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\ImageService;
use App\Support\Html;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request)
    {
        // Pastikan semua halaman statis yang wajib tersedia.
        foreach (Page::KEYS as $key => $judul) {
            Page::firstOrCreate(['key' => $key], ['judul' => $judul]);
        }

        $keys = $request->boolean('rbzi')
            ? array_map(fn ($slug) => 'rb_'.str_replace('-', '_', $slug), array_keys(config('rbzi.areas')))
            : array_keys(Page::KEYS);

        return view('admin.pages.index', ['pages' => Page::whereIn('key', $keys)->orderByRaw("FIELD(`key`, '".implode("','", $keys)."')")->get()]);
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(PageRequest $request, Page $page)
    {
        $data = ['judul' => $request->validated('judul'), 'isi' => Html::clean($request->validated('isi'))];
        if ($request->boolean('hapus_gambar')) {
            $this->images->delete($page->gambar);
            $data['gambar'] = null;
        }
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->images->replace($request->file('gambar'), $page->gambar, 'pages');
        }
        if ($page->isRbziArea()) {
            if ($request->has('icon_size')) {
                $data['icon_size'] = $request->integer('icon_size');
            }
            $icon = $page->icon_image;
            if ($request->boolean('hapus_icon_image')) {
                $this->images->delete($icon);
                $icon = null;
            }
            $data['icon_image'] = $this->images->replace($request->file('icon_image'), $icon, 'pages/rbzi-icons');
        }
        $page->update($data);

        return redirect()->route('admin.pages.index', $page->isRbziArea() ? ['rbzi' => 1] : [])->with('success', 'Halaman "'.$page->judul.'" berhasil diperbarui.');
    }
}
