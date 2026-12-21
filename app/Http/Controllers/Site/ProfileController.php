<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Official;
use App\Models\Page;
use App\Models\Post;
use App\Models\Unit;
use App\Support\SatuanNavigation;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function section(string $section)
    {
        $key = ['visi-misi' => 'visi_misi', 'tugas-fungsi' => 'tugas_fungsi', 'sejarah-singkat' => 'sejarah'][$section] ?? null;
        abort_unless($key, 404);

        return view('site.profile.section', [
            'page' => Page::byKey($key) ?? new Page(['key' => $key, 'judul' => Page::KEYS[$key]]),
            'title' => ['visi-misi' => 'Visi & Misi', 'tugas-fungsi' => 'Tugas & Fungsi', 'sejarah-singkat' => 'Sejarah Singkat'][$section],
        ]);
    }

    public function relatedUnit(string $slug)
    {
        $unit = config('satuan')[$slug] ?? null;
        abort_unless($unit, 404);

        return view('site.profile.related-unit', ['unit' => $unit, 'slug' => $slug, 'page' => Page::byKey('satuan_'.str_replace('-', '_', $slug))]);
    }

    /** Profil Puslatdiksarmil: sejarah, visi misi, tugas & fungsi, lingkup pendidikan. */
    public function profile()
    {
        $keys = ['sejarah', 'visi_misi', 'tugas_fungsi', 'lingkup_pendidikan'];
        $pages = Page::whereIn('key', $keys)->get()->keyBy('key');

        return view('site.profile.index', [
            'sections' => collect($keys)->map(fn ($k) => $pages[$k] ?? new Page(['key' => $k, 'judul' => Page::KEYS[$k]])),
        ]);
    }

    public function leaders()
    {
        return view('site.profile.leaders', [
            'komandan' => Official::komandanForDisplay(),
            'wadan' => Official::where('level', 'wadan')->orderBy('urutan')->first(),
            'sambutan' => Page::sambutanKomandanForDisplay(),
            'pejabat' => Official::with('unit')->where('level', 'pejabat')
                ->get()->sortBy(fn ($o) => [array_search($o->unsur, array_keys(Official::UNSUR)), $o->urutan])->values(),
        ]);
    }

    /** Bagan otomatis dari data pejabat, dikelompokkan per unsur. */
    public function structure()
    {
        $pejabat = Official::with('unit')->where('level', 'pejabat')->orderBy('urutan')->orderBy('id')->get()->groupBy('unsur');

        return view('site.profile.structure', [
            'komandan' => Official::komandanForDisplay(),
            'wadan' => Official::where('level', 'wadan')->orderBy('urutan')->first(),
            'groups' => collect(Official::UNSUR)->map(fn ($label, $unsur) => ['label' => $label, 'officials' => $pejabat[$unsur] ?? collect()])
                ->filter(fn ($group) => $group['officials']->isNotEmpty()),
            'bagan' => setting('bagan_struktur'),
        ]);
    }

    public function units()
    {
        $units = Unit::ordered()->get()->groupBy('type');

        return view('site.profile.units', [
            'groups' => collect(array_keys(Unit::TYPES))->mapWithKeys(fn ($t) => [$t => $units[$t] ?? collect()]),
        ]);
    }

    public function unit(Request $request, Unit $unit)
    {
        $unit->load('officials');
        $navigation = SatuanNavigation::menu();

        return view('site.profile.unit', [
            'unit' => $unit,
            'navigationLabel' => $navigation['label'],
            'navigationGroup' => collect($navigation['groups'])->first(fn ($group) => in_array($unit->slug, array_column($group['children'], 2), true)),
            'kegiatan' => Post::published()->where('unit_id', $unit->id)->whereIn('type', [Post::TYPE_KEGIATAN, Post::TYPE_BERITA])
                ->latestPublished()->paginate(6)->withQueryString(),
        ]);
    }

    public function schools(Request $request)
    {
        $q = trim((string) $request->input('q'));

        return view('site.profile.schools', [
            'schools' => Unit::where('type', 'sekolah')
                ->when($q !== '', fn ($query) => $query->where('name', 'like', '%'.$q.'%'))
                ->with(['officials' => fn ($o) => $o->orderBy('urutan')])
                ->ordered()->get(),
            'q' => $q,
        ]);
    }
}
