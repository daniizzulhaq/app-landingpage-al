<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CommanderHistoryRequest;
use App\Models\CommanderHistory;
use App\Services\ImageService;
use Illuminate\Http\Request;

class CommanderHistoryController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request)
    {
        return view('admin.commander-histories.index', [
            'histories' => CommanderHistory::query()
                ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->string('q').'%'))
                ->orderByDesc('tahun_mulai')->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.commander-histories.form', ['history' => new CommanderHistory(['tahun_mulai' => now()->year, 'jabatan' => 'Komandan Puslatdiksarmil', 'is_active' => true])]);
    }

    public function store(CommanderHistoryRequest $request)
    {
        $data = $request->safe()->except(['foto', 'hapus_foto']);
        $data['is_active'] = $request->boolean('is_active');
        $data['foto'] = $request->hasFile('foto') ? $this->images->store($request->file('foto'), 'commander-histories') : null;
        CommanderHistory::create($data);

        return redirect()->route('admin.commander-histories.index')->with('success', 'Riwayat komandan berhasil ditambahkan.');
    }

    public function edit(CommanderHistory $commanderHistory)
    {
        return view('admin.commander-histories.form', ['history' => $commanderHistory]);
    }

    public function update(CommanderHistoryRequest $request, CommanderHistory $commanderHistory)
    {
        $data = $request->safe()->except(['foto', 'hapus_foto']);
        $data['is_active'] = $request->boolean('is_active');
        $photo = $commanderHistory->foto;
        if ($request->boolean('hapus_foto')) {
            $this->images->delete($photo);
            $photo = null;
        }
        $data['foto'] = $this->images->replace($request->file('foto'), $photo, 'commander-histories');
        $commanderHistory->update($data);

        return redirect()->route('admin.commander-histories.index')->with('success', 'Riwayat komandan berhasil diperbarui.');
    }

    public function destroy(CommanderHistory $commanderHistory)
    {
        $this->images->delete($commanderHistory->foto);
        $commanderHistory->delete();

        return redirect()->route('admin.commander-histories.index')->with('success', 'Riwayat komandan berhasil dihapus.');
    }
}
