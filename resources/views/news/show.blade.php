@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
    @if($news->image)
        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" 
             style="width: 100%; max-height: 400px; object-fit: cover;">
    @endif
    
    <div style="padding: 2.5rem;">
        <!-- Meta -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <span style="background: linear-gradient(135deg, #dbeafe, #ede9fe); color: #4f46e5; padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600;">
                    <i class="fas fa-tag"></i> {{ $news->category }}
                </span>
                <span style="color: #94a3b8; font-size: 0.9rem;">
                    <i class="far fa-calendar-alt"></i> 
                    {{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('d M Y H:i') : 'Draft' }}
                </span>
                <span style="color: #94a3b8; font-size: 0.9rem;">
                    <i class="fas fa-user"></i> {{ $news->author }}
                </span>
            </div>
            <span style="padding: 0.3rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600; {{ $news->is_published ? 'background: #d1fae5; color: #065f46;' : 'background: #fef3c7; color: #92400e;' }}">
                <i class="fas {{ $news->is_published ? 'fa-check-circle' : 'fa-clock' }}"></i>
                {{ $news->is_published ? 'Published' : 'Draft' }}
            </span>
        </div>
        
        <!-- Title -->
        <h1 style="font-size: 2.5rem; font-weight: 800; line-height: 1.3; margin-bottom: 1.5rem; letter-spacing: -0.5px;">
            {{ $news->title }}
        </h1>
        
        <!-- Content -->
        <div style="line-height: 1.9; font-size: 1.05rem; color: #334155; white-space: pre-wrap;">
            {{ $news->content }}
        </div>
        
        <!-- Actions -->
        <div style="margin-top: 2.5rem; padding-top: 2rem; border-top: 2px solid #f1f5f9; display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('news.edit', $news) }}" class="btn-primary" style="padding: 0.7rem 1.5rem; text-decoration: none;">
                <i class="fas fa-edit"></i> Edit Berita
            </a>
            <form action="{{ route('news.destroy', $news) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="padding: 0.7rem 1.5rem; border-radius: 50px; background: #fee2e2; color: #dc2626; border: none; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-trash"></i> Hapus Berita
                </button>
            </form>
            <a href="{{ route('news.index') }}" style="padding: 0.7rem 1.5rem; border-radius: 50px; background: #e2e8f0; color: #64748b; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection