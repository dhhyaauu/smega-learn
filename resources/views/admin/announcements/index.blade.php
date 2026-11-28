<x-admin-layout>
    <x-slot name="title">Kelola Pengumuman</x-slot>

<div class="panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 class="panel-title" style="margin-bottom: 4px;">Kelola Pengumuman Landing Page</h2>
            <small style="color: #8492a6;">Pengumuman aktif akan muncul otomatis di halaman utama website</small>
        </div>
        <button onclick="openModal('modalCreate')" class="btn btn-blue">
            <i class="fas fa-plus"></i> Tambah Pengumuman
        </button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="28%">Judul</th>
                    <th width="36%">Konten</th>
                    <th width="10%">Tanggal</th>
                    <th width="8%">Status</th>
                    <th width="14%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $index => $announcement)
                <tr style="vertical-align: top;">
                    <td style="padding-top: 18px;">{{ $announcements->firstItem() + $index }}</td>
                    <td style="white-space: normal; padding: 16px 12px;">
                        <div style="font-weight: 700; font-size: 13px; color: #1e293b; line-height: 1.6;">
                            {{ $announcement->title }}
                        </div>
                    </td>
                    <td style="white-space: normal; padding: 16px 12px;">
                        <div style="font-size: 12px; color: #64748b; line-height: 1.8;">
                            {{ Str::limit($announcement->content, 120) }}
                        </div>
                    </td>
                    <td style="padding-top: 18px;">
                        {{ \Carbon\Carbon::parse($announcement->published_date)->format('d/m/Y') }}
                    </td>
                    <td style="padding-top: 16px;">
                        @if($announcement->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td style="padding-top: 14px;">
                        <button onclick="openEdit(
                            {{ $announcement->id }},
                            '{{ addslashes($announcement->title) }}',
                            '{{ addslashes($announcement->content) }}',
                            '{{ $announcement->published_date }}',
                            {{ $announcement->is_active ? 'true' : 'false' }}
                        )" class="btn btn-yellow btn-sm" style="margin-bottom: 5px;">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form action="{{ route('admin.announcements.destroy', $announcement->id) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:#fee2e2; color:#dc2626;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#8492a6; padding: 40px 20px;">
                        <i class="fas fa-bullhorn" style="font-size:28px; margin-bottom:10px; display:block; opacity:.3;"></i>
                        Belum ada pengumuman. Klik "Tambah Pengumuman" untuk membuat baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $announcements->links() }}
    </div>
</div>


{{-- ===================== MODAL CREATE ===================== --}}
<div id="modalCreate" style="display:none; position:fixed; z-index:999; inset:0; background:rgba(0,0,0,.5); overflow-y:auto;">
    <div style="background:white; margin:40px auto; padding:28px; width:90%; max-width:600px; border-radius:14px; position:relative;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-size:16px; font-weight:700;"><i class="fas fa-plus-circle" style="color:#3478f6;"></i> Tambah Pengumuman</h3>
            <button onclick="closeModal('modalCreate')" style="background:none; border:none; font-size:20px; cursor:pointer; color:#8492a6;">&times;</button>
        </div>

        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf
            <div class="form-group" style="margin-bottom:14px;">
                <label>Judul <span style="color:#ef4444;">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pengumuman Penerimaan Siswa Baru" style="width:100%;">
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <label>Konten <span style="color:#ef4444;">*</span></label>
                <textarea name="content" rows="5" required placeholder="Tulis isi pengumuman di sini..." style="width:100%;">{{ old('content') }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <label>Tanggal Publikasi <span style="color:#ef4444;">*</span></label>
                <input type="date" name="published_date" value="{{ old('published_date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Aktifkan langsung (muncul di landing page)</span>
                </label>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeModal('modalCreate')" class="btn btn-gray">Batal</button>
                <button type="submit" class="btn btn-blue"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>


{{-- ===================== MODAL EDIT ===================== --}}
<div id="modalEdit" style="display:none; position:fixed; z-index:999; inset:0; background:rgba(0,0,0,.5); overflow-y:auto;">
    <div style="background:white; margin:40px auto; padding:28px; width:90%; max-width:600px; border-radius:14px; position:relative;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-size:16px; font-weight:700;"><i class="fas fa-edit" style="color:#d97706;"></i> Edit Pengumuman</h3>
            <button onclick="closeModal('modalEdit')" style="background:none; border:none; font-size:20px; cursor:pointer; color:#8492a6;">&times;</button>
        </div>

        <form id="formEdit" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group" style="margin-bottom:14px;">
                <label>Judul <span style="color:#ef4444;">*</span></label>
                <input type="text" id="editTitle" name="title" required style="width:100%;">
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <label>Konten <span style="color:#ef4444;">*</span></label>
                <textarea id="editContent" name="content" rows="5" required style="width:100%;"></textarea>
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <label>Tanggal Publikasi <span style="color:#ef4444;">*</span></label>
                <input type="date" id="editDate" name="published_date" required>
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" id="editIsActive" name="is_active" value="1">
                    <span>Aktifkan (muncul di landing page)</span>
                </label>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeModal('modalEdit')" class="btn btn-gray">Batal</button>
                <button type="submit" class="btn btn-yellow"><i class="fas fa-save"></i> Update</button>
            </div>
        </form>
    </div>
</div>


<script>
function openModal(id) {
    document.getElementById(id).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).style.display = 'none';
    document.body.style.overflow = '';
}

function openEdit(id, title, content, date, isActive) {
    document.getElementById('formEdit').action = '/admin/announcements/' + id;
    document.getElementById('editTitle').value = title;
    document.getElementById('editContent').value = content;
    document.getElementById('editDate').value = date;
    document.getElementById('editIsActive').checked = isActive;
    openModal('modalEdit');
}

// Tutup modal kalau klik backdrop
document.getElementById('modalCreate').addEventListener('click', function(e) {
    if (e.target === this) closeModal('modalCreate');
});
document.getElementById('modalEdit').addEventListener('click', function(e) {
    if (e.target === this) closeModal('modalEdit');
});

// Buka modal create kalau ada error validasi
@if($errors->any())
    openModal('modalCreate');
@endif
</script>

</x-admin-layout>
