@php
    $limits = $limits ?? App\Support\UploadLimits::current();
    $message = $message ?? 'Ukuran total kiriman melebihi batas unggahan hosting. Kurangi jumlah atau ukuran berkas, lalu kirim ulang.';
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Unggahan terlalu besar</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5" style="max-width:720px">
        <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
            <p class="text-secondary small">Unggahan belum tersimpan</p>
            <h1 class="h3 mb-3">Unggahan terlalu besar</h1>
            <p>{{ $message }}</p>
            @if ($limits['postBytes'] > 0)<p>Batas total satu kiriman pada hosting ini: <strong>{{ number_format($limits['postBytes'] / 1048576, 1, ',', '.') }} MB</strong>, termasuk seluruh foto, lampiran, dan isi formulir.</p>@endif
            <p>Kembali ke formulir untuk mengurangi berkas. Periksa kembali isian dan pilihan foto sebelum mengirim ulang.</p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="button" class="btn btn-primary" onclick="history.back()">Kembali ke formulir</button>
                <a href="{{ url('/admin') }}" class="btn btn-outline-secondary">Buka panel admin</a>
            </div>
        </div></div>
    </main>
</body>
</html>
