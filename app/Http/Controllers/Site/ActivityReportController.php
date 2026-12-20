<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ActivityReport;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:200',
            'unit_id' => 'nullable|integer|exists:units,id',
            'kategori' => ['nullable', Rule::in(array_keys(ActivityReport::categories()))],
            'media' => 'nullable|in:foto,video',
        ]);
        $reports = ActivityReport::published()->with('unit')
            ->when($filters['q'] ?? null, fn ($q, $value) => $q->where('judul', 'like', '%'.$value.'%'))
            ->when($filters['unit_id'] ?? null, fn ($q, $value) => $q->where('unit_id', $value))
            ->when($filters['kategori'] ?? null, fn ($q, $value) => $q->where('kategori', $value))
            ->when(($filters['media'] ?? null) === 'foto', fn ($q) => $q->withPhotos())
            ->when(($filters['media'] ?? null) === 'video', fn ($q) => $q->withVideo())
            ->orderByDesc('tanggal')->orderByDesc('id')->paginate(12)->withQueryString();

        return view('site.reports.index', ['reports' => $reports, 'units' => Unit::ordered()->get()]);
    }

    public function show(string $slug)
    {
        $report = ActivityReport::published()->with('unit')->where('slug', $slug)->firstOrFail();

        return view('site.reports.show', compact('report'));
    }
}
