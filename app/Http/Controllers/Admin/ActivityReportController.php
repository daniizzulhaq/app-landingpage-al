<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityReportRequest;
use App\Models\ActivityReport;
use App\Models\Unit;
use App\Services\ContentWorkflow;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ActivityReportController extends Controller
{
    public function __construct(private ImageService $images, private ContentWorkflow $workflow) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', ActivityReport::class);
        $request->validate(['q' => 'nullable|string|max:200', 'status' => 'nullable|in:draft,pending,published,rejected']);
        $reports = ActivityReport::ownedBy($request->user())->with('unit')
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%'.$request->q.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('updated_at')->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function create()
    {
        $this->authorize('create', ActivityReport::class);

        return $this->form(new ActivityReport(['tanggal' => now()]));
    }

    public function store(ActivityReportRequest $request)
    {
        return $this->save($request, new ActivityReport);
    }

    public function edit(ActivityReport $report)
    {
        $this->authorize('update', $report);

        return $this->form($report);
    }

    public function update(ActivityReportRequest $request, ActivityReport $report)
    {
        return $this->save($request, $report);
    }

    private function form(ActivityReport $report)
    {
        return view('admin.reports.form', [
            'report' => $report,
            'units' => Unit::ordered()->pluck('name', 'id')->all(),
            'canPublish' => ContentWorkflow::canPublishDirectly(auth()->user()),
        ]);
    }

    private function save(ActivityReportRequest $request, ActivityReport $report)
    {
        $newFiles = [];
        $removedPhotos = $request->validated('remove_photos', []);
        $oldVideo = $report->video_path;
        try {
            DB::transaction(function () use ($request, $report, &$newFiles, $removedPhotos) {
                $report->fill($request->safe()->only(['judul', 'kategori', 'tanggal', 'lokasi', 'deskripsi', 'youtube_url']));
                $report->unit_id = $request->user()->isSuperAdmin() ? $request->validated('unit_id') : $request->user()->unit_id;
                $report->user_id ??= $request->user()->id;
                $photos = array_values(array_diff($report->photos ?? [], $removedPhotos));
                foreach ($request->file('photos', []) as $photo) {
                    $path = $this->images->store($photo, 'reports/photos');
                    $photos[] = $path;
                    $newFiles[] = $path;
                }
                $report->photos = $photos;
                if ($request->boolean('remove_video')) {
                    $report->video_path = null;
                }
                if ($request->hasFile('video')) {
                    $report->video_path = $request->file('video')->store('reports/videos', 'public');
                    $newFiles[] = $report->video_path;
                }
                $report->forceFill($this->workflow->statusFor($request->user(), $request->validated('action'), $report));
                $report->save();
            });
        } catch (\Throwable $e) {
            foreach ($newFiles as $path) {
                $this->deleteMedia($path);
            }
            throw $e;
        }
        foreach ($removedPhotos as $path) {
            $this->deleteMedia($path);
        }
        if ($oldVideo && $oldVideo !== $report->video_path) {
            $this->deleteMedia($oldVideo);
        }

        $message = match ($report->status) {
            'published' => 'Laporan ditayangkan di halaman publik dan galeri sesuai jenis dokumentasi.',
            'pending' => 'Laporan dikirim untuk persetujuan admin.',
            default => 'Laporan disimpan sebagai draf.',
        };

        return redirect()->route('admin.reports.edit', $report)->with('success', $message);
    }

    public function destroy(ActivityReport $report)
    {
        $this->authorize('delete', $report);
        foreach ($report->photos ?? [] as $path) {
            $this->deleteMedia($path);
        }
        if ($report->video_path) {
            $this->deleteMedia($report->video_path);
        }
        $report->delete();

        return redirect()->route('admin.reports.index')->with('success', 'Laporan dihapus.');
    }

    private function deleteMedia(string $path): void
    {
        Storage::disk('public')->delete($path);
        if (str_starts_with($path, 'reports/photos/')) {
            $this->images->delete($path);
        }
    }

    public function approve(Request $request, ActivityReport $report)
    {
        $this->authorize('approve', $report);
        abort_unless($report->status === 'pending', 409);
        abort_unless($report->photos || $report->video_path || $report->youtube_url, 422);
        $this->workflow->approve($report, $request->user());

        return back()->with('success', 'Laporan disetujui dan ditayangkan di halaman publik serta galeri.');
    }

    public function reject(Request $request, ActivityReport $report)
    {
        $this->authorize('approve', $report);
        abort_unless($report->status === 'pending', 409);
        $data = $request->validate(['catatan_revisi' => 'required|string|max:2000']);
        $this->workflow->reject($report, $request->user(), $data['catatan_revisi']);

        return back()->with('success', 'Laporan dikembalikan untuk diperbaiki.');
    }
}
