@extends('master')
@section('title', 'SerambiBerita — Portal Berita Terkini Indonesia')
@section('body')

<div class="container py-4">

    @if ($headline)
    <a href="{{ url('/posts/'.$headline->id) }}" class="headline-card d-block mb-5">
        <img src="{{ $headline->image ?? 'https://picsum.photos/seed/default/900/540' }}" alt="{{ $headline->title }}">
        <div class="headline-body">
            <span class="badge-category">{{ $headline->category }}</span>
            <h1>{{ $headline->title }}</h1>
            <div class="meta-info">
                <i class="bi bi-person-circle"></i> {{ $headline->publisher }}
                &nbsp;&bull;&nbsp;
                <i class="bi bi-clock"></i> {{ optional($headline->published_at)->translatedFormat('d F Y') }}
            </div>
        </div>
    </a>
    @endif

    <h2 class="section-title">Berita Terbaru</h2>

    @if ($others->count())
    <div class="row g-4">
        @foreach ($others as $post)
        <div class="col-md-6 col-lg-4">
            <a href="{{ url('/posts/'.$post->id) }}" class="text-decoration-none">
                <div class="news-card">
                    <img src="{{ $post->image ?? 'https://picsum.photos/seed/default/900/540' }}" alt="{{ $post->title }}">
                    <div class="card-body">
                        <span class="badge-category mb-2 d-inline-block">{{ $post->category }}</span>
                        <h3 class="card-title mb-2">{{ $post->title }}</h3>
                        <p class="excerpt mb-2">{{ $post->excerpt }}</p>
                        <div class="meta-info">
                            <i class="bi bi-person"></i> {{ $post->publisher }}
                            &nbsp;&bull;&nbsp;
                            <i class="bi bi-clock"></i> {{ optional($post->published_at)->translatedFormat('d M Y') }}
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @else
    <div class="alert alert-warning">Belum ada berita lain yang dipublikasikan.</div>
    @endif

    @if ($posts->isEmpty())
    <div class="alert alert-info mt-4">
        Belum ada berita. Jalankan <code>php artisan db:seed</code> untuk mengisi data contoh.
    </div>
    @endif

</div>
@stop
