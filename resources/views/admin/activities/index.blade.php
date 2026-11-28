<x-admin-layout>
    <x-slot name="title">Kelola Kegiatan</x-slot>

<div class="panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 class="panel-title" style="margin-bottom: 4px;">Kelola Informasi Kegiatan</h2>
            <small style="color: #8492a6;">Kegiatan aktif akan muncul di bagian "Informasi Kegiatan" pada halaman publik</small>
        </div>
        <button onclick="openModal('modalCreate')" class="btn btn-blue">
            <i class="fas fa-plus"></i> Tambah Kegiatan
        </button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="22%">Nama Kegiatan</th>
                    <th width="10%">Tanggal</th>
                    <th width="12%">Waktu</th>
                    <th width="14%">Lokasi</th>
                    <th width="14%">Peserta</th>
                    <th width="8%">Status</th>
                    <th width="16%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $index => $activity)
                <tr style="vertical-align: top;">
                    <td style="padding-top: 18px;">{{ $activities->firstItem() + $index }}</td>
                    <td style="white-space: normal; padding: 16px 12px;">
                        <div style="font-weight: 700; font-size: 14px; color: #1e293b; line-height: 1.6; margin-bottom: 4px;">
                            {{ $activity->title }}
                        </div>
                        <div style="font-size: 12px; color: #64748b; line-height: 1.6;">
                            {{ Str::limit($activity->description, 60) }}
                        </div>
                    </td>
                    <td style="padding: 16px 12px; font-size: 13px;">
                        {{ \Carbon\Carbon::parse($activity->activity_date)->format('d/m/Y') }}
                    </td>
                    <td style="padding: 16px 12px; font-size: 13px;">
                        @if($activity->start_time)
                            {{ \Carbon\Carbon::parse($activity->start_time)->format('H:i') }}
                            @if($activity->end_time)
                                – {{ \Carbon\Carbon::parse($activity->end_time)->format('H:i') }}
                            @endif
                        @else
                            <span style="color:#8492a6;">-</span>
                        @endif
                    </td>
                    <td style="padding: 16px 12px; font-size: 13px; white-space: normal;">
                        {{ $activity->location ?? '-' }}
                    </td>
                    <td style="padding: 16px 12px; font-size: 13px; white-space: normal;">
                        {{ $activity->participants ?? '-' }}
                    </td>
                    <td style="padding-top: 16px;">
                        @if($activity->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td style="padding-top: 14px;">
                        <button onclick="openEdit(
                            {{ $activity->id }},
                            '{{ addslashes($activity->title) }}',
                            '{{ addslashes($activity->description) }}',
                            '{{ $activity->activity_date->format('Y-m-d') }}',
                            '{{ $activity->start_time ?? '' }}',
                            '{{ $activity->end_time ?? '' }}',
                            '{{ addslashes($activity->location ?? '') }}',
                            '{{ addslashes($activity->participants ?? '') }}',
                            {{ $activity->is_active ? 'true' : 'false' }}
                        )" class="btn btn-yellow btn-sm" style="margin-bottom: 5px;">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.activities.destroy', $activity->id) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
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
                    <td colspan="8" style="text-align:center; color:#8492a6; padding:40px 20px;">
                        <i class="fas fa-calendar-xmark" style="font-size:28px; display:block; margin-bottom:10px; opacity:.3;"></i>
                        Belum ada kegiatan. Klik "Tambah Kegiatan" untuk membuat baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $activities->links() }}
    </div>
</div>


{{-- ===================== MODAL CREATE ===================== --}}
<div id="modalCreate" style="display:none; position:fixed; z-index:999; inset:0; background:rgba(0,0,0,.5); overflow-y:auto;">
    <div style="background:white; margin:30px auto; padding:28px; width:90%; max-width:650px; border-radius:14px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-size:16px; font-weight:700;"><i class="fas fa-plus-circle" style="color:#3478f6;"></i> Tambah Kegiatan</h3>
            <button onclick="closeModal('modalCreate')" style="background:none; border:none; font-size:20px; cursor:pointer; color:#8492a6;">&times;</button>
        </div>

        <form action="{{ route('admin.activities.store') }}" method="POST">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Nama Kegiatan <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Upacara Hari Pahlawan" style="width:100%;">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Deskripsi <span style="color:#ef4444;">*</span></label>
                    <textarea name="description" rows="3" required placeholder="Deskripsi kegiatan..." style="width:100%;">{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Tanggal Kegiatan <span style="color:#ef4444;">*</span></label>
                    <input type="date" name="activity_date" value="{{ old('activity_date', date('Y-m-d')) }}" required style="width:100%;">
                </div>
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="Contoh: Lapangan Upacara" style="width:100%;">
                </div>
                <div class="form-group">
                    <label>Waktu Mulai</label>
                    <input type="time" name="start_time" value="{{ old('start_time') }}" style="width:100%;">
                </div>
                <div class="form-group">
                    <label>Waktu Selesai</label>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" style="width:100%;">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Peserta</label>
                    <input type="text" name="participants" value="{{ old('participants') }}" placeholder="Contoh: Semua Siswa, Kelas XII, Guru dan Staff" style="width:100%;">
                </div>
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
    <div style="background:white; margin:30px auto; padding:28px; width:90%; max-width:650px; border-radius:14px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-size:16px; font-weight:700;"><i class="fas fa-edit" style="color:#d97706;"></i> Edit Kegiatan</h3>
            <button onclick="closeModal('modalEdit')" style="background:none; border:none; font-size:20px; cursor:pointer; color:#8492a6;">&times;</button>
        </div>

        <form id="formEdit" action="" method="POST">
            @csrf
            @method('PUT')
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Nama Kegiatan <span style="color:#ef4444;">*</span></label>
                    <input type="text" id="editTitle" name="title" required style="width:100%;">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Deskripsi <span style="color:#ef4444;">*</span></label>
                    <textarea id="editDescription" name="description" rows="3" required style="width:100%;"></textarea>
                </div>
                <div class="form-group">
                    <label>Tanggal Kegiatan <span style="color:#ef4444;">*</span></label>
                    <input type="date" id="editDate" name="activity_date" required style="width:100%;">
                </div>
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" id="editLocation" name="location" style="width:100%;">
                </div>
                <div class="form-group">
                    <label>Waktu Mulai</label>
                    <input type="time" id="editStartTime" name="start_time" style="width:100%;">
                </div>
                <div class="form-group">
                    <label>Waktu Selesai</label>
                    <input type="time" id="editEndTime" name="end_time" style="width:100%;">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Peserta</label>
                    <input type="text" id="editParticipants" name="participants" style="width:100%;">
                </div>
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
function openEdit(id, title, desc, date, startTime, endTime, location, participants, isActive) {
    document.getElementById('formEdit').action = '/admin/activities/' + id;
    document.getElementById('editTitle').value = title;
    document.getElementById('editDescription').value = desc;
    document.getElementById('editDate').value = date;
    document.getElementById('editStartTime').value = startTime;
    document.getElementById('editEndTime').value = endTime;
    document.getElementById('editLocation').value = location;
    document.getElementById('editParticipants').value = participants;
    document.getElementById('editIsActive').checked = isActive;
    openModal('modalEdit');
}
document.getElementById('modalCreate').addEventListener('click', function(e) {
    if (e.target === this) closeModal('modalCreate');
});
document.getElementById('modalEdit').addEventListener('click', function(e) {
    if (e.target === this) closeModal('modalEdit');
});
@if($errors->any())
    openModal('modalCreate');
@endif
</script>

</x-admin-layout>
