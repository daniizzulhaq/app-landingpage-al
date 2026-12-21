@extends('layouts.public')
@section('title', $product->judul)
@section('description', $product->excerpt())
@section('og_image', media_url($product->foto))
@section('og_type', 'article')
@section('content')
    <x-site.page-hero title="Produk Unggulan" headingTag="div" :crumbs="['Produk Unggulan' => route('site.products.index'), $product->judul => null]" subtitle="Dokumentasi kegiatan dan rilis produk unggulan Puslatdiksarmil." />
    <section class="section featured-products-section"><div class="container">
        @include('site.products._release', ['product' => $product, 'detail' => true])
        <a href="{{ route('site.products.index') }}" class="btn btn-outline-navy mt-4"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Semua Produk Unggulan</a>
    </div></section>
@endsection
