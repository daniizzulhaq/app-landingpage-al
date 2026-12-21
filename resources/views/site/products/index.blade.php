@extends('layouts.public')
@section('title', 'PRODUK UNGGULAN')
@section('description', 'Produk unggulan, foto kegiatan, dan rilis berita Puslatdiksarmil Kodiklatal.')
@section('content')
    <x-site.page-hero title="PRODUK UNGGULAN" :crumbs="['Produk Unggulan' => null]" subtitle="Dokumentasi kegiatan, karya, dan rilis produk unggulan Puslatdiksarmil." />
    <section class="section featured-products-section"><div class="container">
        @forelse ($products as $product)
            @include('site.products._release', ['product' => $product])
        @empty
            <div class="featured-release featured-release-empty">
                <h2>Produk Unggulan</h2>
                <div class="featured-empty-photo"><i class="bi bi-image" aria-hidden="true"></i><span>Dokumentasi kegiatan belum tersedia.</span></div>
                <p>Produk unggulan beserta foto kegiatan dan rilis beritanya akan ditampilkan di sini.</p>
            </div>
        @endforelse
        <div class="mt-5">{{ $products->links() }}</div>
    </div></section>
@endsection
