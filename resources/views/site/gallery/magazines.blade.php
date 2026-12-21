@extends('layouts.public')
@section('title', 'Galeri Majalah')
@section('description', 'Publikasi dan majalah digital '.setting('site_name').'.')
@section('content')
    <x-site.page-hero title="Majalah" :crumbs="['Galeri' => null, 'Majalah' => null]" subtitle="Baca publikasi dan majalah digital yang tersedia untuk masyarakat." />
    <section class="section"><div class="container">
        @include('site.partials.document-cards', ['documents' => $documents, 'emptyMessage' => 'Majalah digital belum tersedia.'])
        <div class="mt-5">{{ $documents->links() }}</div>
    </div></section>
@endsection
