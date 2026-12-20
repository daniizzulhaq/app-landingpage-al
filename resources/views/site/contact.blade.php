@extends('layouts.public')
@section('title', 'Kontak dan Lokasi')
@section('description', 'Alamat, peta lokasi, telepon, email, jam pelayanan, dan media sosial '.setting('site_name', 'PUSLATDIKSARMIL KODIKLATAL').'.')

@section('content')
    <x-site.page-hero title="Kontak dan Lokasi" :crumbs="['Informasi Publik' => null, 'Kontak dan Lokasi' => null]" />
    <section class="section">
        <div class="container">
            @include('site.partials.contact-block')
        </div>
    </section>
@endsection
