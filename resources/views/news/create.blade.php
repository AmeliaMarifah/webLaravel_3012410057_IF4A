@extends('layouts.app')

@section('title', 'Tambah Berita')

@section('content')
<div class="page-header">
    <h2><i class="fas fa-plus-circle"></i> Tambah Berita Baru</h2>
</div>

<div style="background: white; border-radius: 16px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
    <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">
                <i class="fas fa-heading" style="color: #3b82f6;"></i> Judul Berita <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="title" value="{{ old('title') }}" 
                   style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; transition: all 0.3s;"
                   placeholder="Masukkan judul berita" required>
            @error('title')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">
                <i class="fas fa-tag" style="color: #3b82f6;"></i> Kategori <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="category" value="{{ old('category') }}" 
                   style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; transition: all 0.3s;"
                   placeholder="Contoh: Teknologi, Olahraga, Ekonomi" required>
            @error('category')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">
                <i class="fas fa-user" style="color: #3b82f6;"></i> Penulis <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="author" value="{{ old('author') }}" 
                   style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; transition: all 0.3s;"
                   placeholder="Nama penulis" required>
            @error('author')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">
                <i class="fas fa-align-left" style="color: #3b82f6;"></i> Konten Berita <span style="color: #ef4444;">*</span>
            </label>
            <textarea name="content" rows="10" 
                      style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; font-family: inherit; transition: all 0.3s; resize: vertical;"
                      placeholder="Tulis konten berita di sini..." required>{{ old('content') }}</textarea>
            @error('content')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">
                <i class="fas fa-image" style="color: #3b82f6;"></i> Gambar
            </label>
            <input type="file" name="image" accept="image/*" 
                   style="width: 100%; padding: 0.75rem; border: 2px dashed #e2e8f0; border-radius: 10px; cursor: pointer;">
            <small style="color: #94a3b8; display: block; margin-top: 0.25rem;">
                <i class="fas fa-info-circle"></i> Format: JPG, PNG, GIF | Maks: 2MB
            </small>
            @error('image')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 2rem; padding: 1rem; background: #f8fafc; border-radius: 10px;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                       style="width: 18px; height: 18px; accent-color: #3b82f6;">
                <span style="font-weight: 600; color: #1e293b;">
                    <i class="fas fa-globe"></i> Publikasikan sekarang
                </span>
            </label>
            <small style="color: #94a3b8; margin-left: 28px; display: block;">Berita akan langsung tampil di halaman utama</small>
        </div>
        
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <button type="submit" class="btn-primary" style="padding: 0.8rem 2rem;">
                <i class="fas fa-save"></i> Simpan Berita
            </button>
            <a href="{{ route('news.index') }}" style="padding: 0.8rem 2rem; border-radius: 50px; background: #e2e8f0; color: #64748b; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection