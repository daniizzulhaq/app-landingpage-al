@props(['official'])
@php $tag = $official->unit ? 'a' : 'div'; @endphp
<{{ $tag }} @if ($official->unit) href="{{ route('site.units.show', $official->unit->slug) }}" @endif class="org-card">
    <img src="{{ $official->fotoUrl() }}" alt="" loading="lazy" width="76" height="95">
    <span class="org-card-body">
        <span class="org-card-role">{{ $official->jabatan }}</span>
        <span class="org-card-info">
            <strong>{{ $official->namaTampil() ?: 'Nama belum tersedia' }}</strong>
            @if ($official->pangkatNrp())<span>{{ $official->pangkatNrp() }}</span>@endif
            @if ($official->unit)<span class="org-card-unit">{{ $official->unit->name }}</span>@endif
        </span>
    </span>
</{{ $tag }}>
