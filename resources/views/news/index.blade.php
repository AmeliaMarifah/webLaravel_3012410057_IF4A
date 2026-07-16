@extends('layouts.app')

@section('title', 'Daftar Berita')

@section('content')
<div class="page-header">
    <h2><i class="fas fa-list"></i> Daftar Berita</h2>
    <a href="{{ route('news.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i> Tambah Berita
    </a>
</div>

@if(!isset($news) || $news->isEmpty())
    <div class="empty-state">
        <i class="fas fa-newspaper"></i>
        <h3>Belum Ada Berita</h3>
        <p>Mulai tulis berita pertama Anda sekarang!</p>
        <a href="{{ route('news.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Tambah Berita
        </a>
    </div>
@else
    <div class="news-grid">
        @foreach($news as $item)
            <div class="news-card">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="news-card-image">
                @else
                    <div class="news-card-image" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #e2e8f0, #cbd5e1);">
                        <i class="fas fa-image" style="font-size: 3rem; color: #94a3b8;"></i>
                    </div>
                @endif
                
                <div class="news-card-body">
                    <div class="news-card-meta">
                        <span class="news-card-category">
                            <i class="fas fa-tag"></i> {{ $item->category }}
                        </span>
                        <span class="news-card-date">
                            <i class="far fa-calendar-alt"></i>
                            {{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->format('d M Y') : 'Draft' }}
                        </span>
                    </div>
                    
                    <h3 class="news-card-title">
                        <a href="{{ route('news.show', $item) }}">{{ $item->title }}</a>
                    </h3>
                    
                    <p class="news-card-excerpt">{{ \Illuminate\Support\Str::limit($item->excerpt ?? $item->content, 120) }}</p>
                    
                    <div class="news-card-footer">
                        <span class="news-card-author">
                            <i class="fas fa-user"></i> {{ $item->author }}
                        </span>
                        <span class="news-card-status {{ $item->is_published ? 'status-published' : 'status-draft' }}">
                            <i class="fas {{ $item->is_published ? 'fa-check-circle' : 'fa-clock' }}"></i>
                            {{ $item->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                    
                    <div class="news-card-actions">
                        <a href="{{ route('news.show', $item) }}" class="btn-sm btn-blue">
                            <i class="fas fa-eye"></i> Baca
                        </a>
                        <a href="{{ route('news.edit', $item) }}" class="btn-sm btn-yellow">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('news.destroy', $item) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-sm btn-red" style="width: 100%;">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if(method_exists($news, 'links'))
        <div class="pagination">
            {{ $news->links() }}
        </div>
    @endif
@endif
@endsection