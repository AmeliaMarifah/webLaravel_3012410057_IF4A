@extends('master')
@section('title', $post->title.' — SerambiBerita')
@section('body')

<div class="container py-4">
    <div class="row g-5">

        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="#">{{ $post->category }}</a></li>
                    <li class="breadcrumb-item active text-truncate" style="max-width:250px;">{{ $post->title }}</li>
                </ol>
            </nav>

            <span class="badge-category mb-2 d-inline-block">{{ $post->category }}</span>
            <h1 class="headline-font fw-bold mb-3" style="font-size:1.9rem; line-height:1.3;">{{ $post->title }}</h1>

            <div class="meta-info mb-4 pb-3 border-bottom">
                <i class="bi bi-person-circle"></i> <strong>{{ $post->publisher }}</strong>
                &nbsp;&bull;&nbsp;
                <i class="bi bi-clock"></i> {{ optional($post->published_at)->translatedFormat('d F Y, H:i') }} WIB
            </div>

            <img src="{{ $post->image ?? 'https://picsum.photos/seed/default/900/540' }}"
                 alt="{{ $post->title }}" class="img-fluid rounded mb-4 w-100" style="max-height:460px; object-fit:cover;">

            <article class="fs-5" style="line-height:1.85; color:#222;">
                @foreach (explode("\n", $post->content) as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </article>

            <a href="{{ url('/') }}" class="btn btn-outline-danger mt-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>

        <div class="col-lg-4">
            <h2 class="section-title">Berita Lainnya</h2>
            <div class="d-flex flex-column gap-3">
                @forelse ($others as $other)
                <a href="{{ url('/posts/'.$other->id) }}" class="text-decoration-none">
                    <div class="d-flex gap-3 align-items-center news-card p-2">
                        <img src="{{ $other->image ?? 'https://picsum.photos/seed/default/900/540' }}"
                             alt="{{ $other->title }}" style="width:90px; height:70px; object-fit:cover; border-radius:.35rem;">
                        <div>
                            <div class="fw-semibold" style="font-size:.88rem; line-height:1.3; color:var(--ink);">
                                {{ \Illuminate\Support\Str::limit($other->title, 65) }}
                            </div>
                            <div class="meta-info mt-1" style="font-size:.75rem;">
                                {{ optional($other->published_at)->translatedFormat('d M Y') }}
                            </div>
                        </div>
                    </div>
                </a>
                @empty
                <p class="text-muted">Belum ada berita lain.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@stop
