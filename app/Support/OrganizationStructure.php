<?php

namespace App\Support;

use App\Models\Official;
use App\Models\Setting;
use App\Models\Unit;
use Illuminate\Support\Facades\Schema;

/** Data awal sesuai papan "Struktur Organisasi Puslatdiksarmil". */
class OrganizationStructure
{
    private const PLACEHOLDER = '(diisi admin)';

    /** [unsur, jabatan, nama, pangkat, nrp, foto, slug unit] */
    private const PEJABAT = [
        ['pembantu_pimpinan', 'Kadepopsdik', 'Tumount, S.M., M.Han., M.Tr.Opsla.', 'Letkol Laut (P)', '17115/P', 'kadepopsdik', 'departemen-operasi-pendidikan'],
        ['pembantu_pimpinan', 'Kadepjian', 'Tarianto', 'Mayor Marinir', '15898/P', 'kadepjian', null],
        ['pembantu_pimpinan', 'Kadeppers', 'Epafroditus Joram K S, SP.', 'Letkol Laut (KH)', '13675/P', 'kadeppers', 'departemen-personel'],
        ['pembantu_pimpinan', 'Kadeplog', 'Ahmad Richard', 'Letkol Laut (S)', '19618/P', 'kadeplog', 'departemen-logistik'],
        ['pelayanan', 'Dansatma', 'Jarkasi', 'Kapten Marinir', '22255/P', 'dansatma', null],
        ['pelayanan', 'Kaur Proga', 'Endang Yuli Setyawati, S.E.', 'Kapten Laut (S/W)', '19828/P', 'kaur-proga', null],
        ['pelayanan', 'Kaset', 'Sujono', 'Lettu Laut (P)', '24272/P', 'kaset', null],
        ['pelayanan', 'Kaakun', 'Rizky W, S.Tr.Han., M.A.P.', 'Kapten Laut (S)', '22962/P', 'kaakun', null],
        ['pelaksana', 'Dansepa', 'Sarman, M.Tr.Opsla.', 'Letkol Marinir', '16658/P', 'dansepa', 'sekolah-perwira'],
        ['pelaksana', 'Danseba', 'Syahril Hidayat, S.T.', 'Letkol Marinir', '17490/P', 'danseba', 'sekolah-bintara'],
        ['pelaksana', 'Danseta', 'Amir Mahmud', 'Letkol Marinir', '19642/P', 'danseta', 'sekolah-tamtama'],
        ['pelaksana', 'Dandemlat', 'Bayu Ario Nusantoro', 'Mayor Marinir', '17039/P', 'dandemlat', null],
    ];

    /** Hanya mengisi data kosong; nama yang sudah diisi admin tidak ditimpa. */
    public static function fill(): void
    {
        // Seeder juga dipanggil oleh migrasi lama, sebelum kolom ini dibuat.
        if (! Schema::hasColumns('officials', ['unsur', 'nrp'])) {
            return;
        }

        self::fillLeader('komandan', 'Komandan Puslatdiksarmil', 1, [
            'nama' => 'Yosafat Indarto, S.T.', 'pangkat' => 'Kolonel Laut (P)', 'nrp' => '13267/P',
        ]);
        self::fillLeader('wadan', 'Wakil Komandan Puslatdiksarmil', 2, [
            'nama' => 'Dr. Kartika W.S., S.H., M.A.P., M.Han.', 'pangkat' => 'Letkol Marinir', 'nrp' => '15571/P',
            'foto' => 'img/pejabat/wadan.webp',
        ]);

        $units = Unit::pluck('id', 'slug');
        $order = [];
        foreach (self::PEJABAT as [$unsur, $jabatan, $nama, $pangkat, $nrp, $foto, $slug]) {
            $order[$unsur] = ($order[$unsur] ?? 0) + 1;
            $unitId = $slug ? ($units[$slug] ?? null) : null;
            $official = Official::where('level', 'pejabat')
                ->where(fn ($q) => $q->where('jabatan', $jabatan)->when($unitId, fn ($w) => $w->orWhere('unit_id', $unitId)))
                ->first() ?? new Official(['level' => 'pejabat', 'nama' => self::PLACEHOLDER]);

            if ($official->nama === self::PLACEHOLDER) {
                $official->fill([
                    'unit_id' => $unitId, 'jabatan' => $jabatan, 'nama' => $nama, 'pangkat' => $pangkat, 'nrp' => $nrp,
                    'foto' => $official->foto ?: "img/pejabat/{$foto}.webp",
                    'unsur' => $unsur, 'urutan' => $order[$unsur],
                ])->save();
            }
        }

        // Pejabat lain yang sudah ada tetap muncul di bagan.
        foreach (Official::with('unit')->where('level', 'pejabat')->whereNull('unsur')->get() as $official) {
            $official->update(['unsur' => match ($official->unit?->type) {
                'departemen' => 'pembantu_pimpinan',
                'sekolah' => 'pelaksana',
                default => 'pelayanan',
            }]);
        }
    }

    private static function fillLeader(string $level, string $jabatan, int $urutan, array $data): void
    {
        $official = Official::where('level', $level)->orderBy('urutan')->first()
            ?? new Official(['level' => $level, 'nama' => self::PLACEHOLDER, 'jabatan' => $jabatan, 'urutan' => $urutan]);
        // Nama komandan juga dapat diisi lewat menu Pengaturan.
        if ($official->nama !== self::PLACEHOLDER || ($level === 'komandan' && setting('commander_name'))) {
            return;
        }
        $data['foto'] = $official->foto ?: ($data['foto'] ?? null);
        $official->fill($data)->save();

        if ($level === 'komandan') {
            Setting::put('commander_name', $official->nama);
            Setting::put('commander_rank', $official->pangkat);
        }
    }
}
