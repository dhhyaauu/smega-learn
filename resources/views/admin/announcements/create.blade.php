<x-admin-layout>
    <x-slot name="title">Tambah Pengumuman</x-slot>

<div class="panel" style="max-width: 800px; margin: 0 auto;">
    <h2 class="panel-title">Tambah Pengumuman Baru</h2>

    <form action="{{ route('admin.announcements.store') }}" method="POST">
        @csrf

        <div class="form-group" style="margin-bottom: 15px;">
            <label>Judul Pengumuman <span style="color: #ef4444;">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" required style="width: 100%;">
            @error('title')
            <small style="color: #ef4444;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label>Konten Pengumuman <span style="color: #ef4444;">*</span></label>
            <textarea name="content" rows="6" required style="width: 100%;">{{ old('content') }}</textarea>
            @error('content')
            <small style="color: #ef4444;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label>Tanggal Publikasi <span style="color: #ef4444;">*</span></label>
            <input type="date" name="published_date" value="{{ old('published_date', date('Y-m-d')) }}" required>
            @error('published_date')
            <small style="color: #ef4444;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                Aktifkan pengumuman ini
            </label>
            <br>
            <small style="color: #8492a6;">Hanya pengumuman aktif yang ditampilkan di landing page</small>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-purple">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-gray">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

</x-admin-layout>
