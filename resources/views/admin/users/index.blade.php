<x-admin-layout title="Akun Pengguna" subtitle="Kelola akun admin dan guru BK.">

<x-slot name="styles">
<style>
@media(max-width:767px) {
    .user-form-row { flex-direction: column !important; }
    .user-form-row .form-group { min-width: 100% !important; width: 100% !important; }
}
</style>
</x-slot>

{{-- Form Tambah Akun --}}
<div class="panel">
    <div class="panel-title"><i class="fa-solid fa-user-plus"></i> Tambah Akun Baru</div>
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="form-row user-form-row" style="margin-bottom:12px;">
            <div class="form-group" style="flex:1;min-width:160px;">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<p style="color:#ef4444;font-size:10px;margin-top:3px;">{{ $message }}</p>@enderror
            </div>
            <div class="form-group" style="flex:1;min-width:180px;">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<p style="color:#ef4444;font-size:10px;margin-top:3px;">{{ $message }}</p>@enderror
            </div>
            <div class="form-group" style="min-width:130px;">
                <label>Role</label>
                <select name="role">
                    <option value="guru_bk">Guru BK</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group" style="min-width:150px;">
                <label>Password</label>
                <input type="password" name="password" required>
                @error('password')<p style="color:#ef4444;font-size:10px;margin-top:3px;">{{ $message }}</p>@enderror
            </div>
            <div class="form-group" style="justify-content:flex-end;">
                <button type="submit" class="btn btn-blue">
                    <i class="fa-solid fa-plus"></i> Tambah
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Import Guru BK --}}
<div class="panel" style="margin-bottom:24px;">
    <div class="panel-title"><i class="fa-solid fa-chalkboard-user"></i> Import Data Guru BK</div>
    <p style="margin:-4px 0 16px;color:#8492a6;font-size:12px;line-height:1.7;">
        Tambahkan data guru BK beserta akun login melalui file Excel.
    </p>
    @if(session('success'))
        <div class="alert-success" style="margin-bottom:12px;"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error" style="margin-bottom:12px;"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error" style="margin-bottom:12px;">
            <ul style="margin:0;padding-left:18px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('admin.import-guru-bk') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap;">
            <div style="flex:1;min-width:220px;">
                <label style="display:block;margin-bottom:7px;font-size:12px;font-weight:600;">File Excel Guru BK</label>
                <input type="file" name="file_guru_bk" accept=".xlsx,.xls" required
                    style="display:block;width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:8px;background:#fff;font-size:12px;">
            </div>
            <button type="submit" class="btn btn-blue" style="height:42px;white-space:nowrap;">
                <i class="fa-solid fa-upload"></i> Upload Guru BK
            </button>
        </div>
    </form>
</div>

{{-- Tabel Pengguna --}}
<div class="panel" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="padding-left:16px;">Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="padding-left:16px;font-weight:600;">
                        {{ $user->name }}
                        @if($user->id === auth()->id())
                            <span style="font-size:10px;color:#3478f6;font-weight:400;"> (Anda)</span>
                        @endif
                    </td>
                    <td style="color:#8492a6;">{{ $user->email }}</td>
                    <td><span class="badge badge-blue">{{ $user->role === 'admin' ? 'Admin' : 'Guru BK' }}</span></td>
                    <td style="text-align:center;">
                        <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td style="text-align:center;">
                        @if($user->id !== auth()->id())
                        <div style="display:flex;justify-content:center;gap:8px;">
                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-yellow' : 'btn-green' }}">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-red"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                        @else
                        <span style="color:#d1d5db;font-size:11px;">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:40px;color:#8492a6;">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</x-admin-layout>
