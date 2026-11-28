<x-admin-layout>
    <x-slot name="title">Audit Log Sistem</x-slot>

<div class="panel">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h2 class="panel-title" style="margin-bottom:4px;">Audit Log Sistem</h2>
            <small style="color:#8492a6;">Rekam jejak semua aktivitas penting di sistem</small>
        </div>
        <button onclick="document.getElementById('filterPanel').style.display = document.getElementById('filterPanel').style.display === 'none' ? 'block' : 'none'" class="btn btn-gray btn-sm">
            <i class="fas fa-filter"></i> Filter
        </button>
    </div>

    {{-- Filter Panel --}}
    <div id="filterPanel" style="display:none; background:#f7f9fd; border:1px solid #e5edf8; border-radius:10px; padding:16px; margin-bottom:20px;">
        <form action="{{ route('admin.audit-logs') }}" method="GET">
            <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:12px; align-items:end;">
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="form-group">
                    <label>Aksi</label>
                    <select name="action">
                        <option value="">Semua Aksi</option>
                        <option value="login"   {{ request('action') === 'login'   ? 'selected' : '' }}>Login</option>
                        <option value="logout"  {{ request('action') === 'logout'  ? 'selected' : '' }}>Logout</option>
                        <option value="create"  {{ request('action') === 'create'  ? 'selected' : '' }}>Create</option>
                        <option value="update"  {{ request('action') === 'update'  ? 'selected' : '' }}>Update</option>
                        <option value="delete"  {{ request('action') === 'delete'  ? 'selected' : '' }}>Delete</option>
                        <option value="approve" {{ request('action') === 'approve' ? 'selected' : '' }}>Approve</option>
                        <option value="reject"  {{ request('action') === 'reject'  ? 'selected' : '' }}>Reject</option>
                        <option value="import"  {{ request('action') === 'import'  ? 'selected' : '' }}>Import</option>
                    </select>
                </div>
                <div style="display:flex; gap:8px;">
                    <button type="submit" class="btn btn-blue">Terapkan</button>
                    <a href="{{ route('admin.audit-logs') }}" class="btn btn-gray">Reset</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Info Total --}}
    <div class="info-box" style="margin-bottom:16px;">
        <i class="fas fa-info-circle"></i>
        Total <strong>{{ $logs->total() }}</strong> aktivitas tercatat
        @if(request('start_date') || request('end_date') || request('action'))
            &nbsp;— hasil filter aktif
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="14%">Waktu</th>
                    <th width="16%">User</th>
                    <th width="8%">Role</th>
                    <th width="9%">Aksi</th>
                    <th width="10%">Model</th>
                    <th width="31%">Deskripsi</th>
                    <th width="8%">IP Address</th>
                </tr>
            </thead>
           
<tbody>
    @forelse($logs as $index => $log)
        <tr>
            {{-- Nomor --}}
            <td>{{ $logs->firstItem() + $index }}</td>

            {{-- Waktu --}}
            <td>
                <small style="color:#8492a6;">
                    {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}
                </small>
            </td>

            {{-- User --}}
            <td>
                @if($log->user)
                    {{ $log->user->name }}
                @else
                    <span style="color:#8492a6; font-style:italic;">
                        System
                    </span>
                @endif
            </td>

            {{-- Role --}}
            <td>
                @if($log->user)
                    @if($log->user->role === 'admin')
                        <span class="badge badge-danger">Admin</span>
                    @elseif($log->user->role === 'guru_bk')
                        <span class="badge badge-warning">Guru BK</span>
                    @elseif($log->user->role === 'siswa')
                        <span class="badge badge-blue">Siswa</span>
                    @else
                        <span class="badge">
                            {{ ucfirst($log->user->role) }}
                        </span>
                    @endif
                @else
                    <span class="badge">-</span>
                @endif
            </td>

            {{-- Aksi --}}
            <td>
                @php
                    $badgeMap = [
                        'login'   => 'badge-blue',
                        'logout'  => 'badge-purple',
                        'create'  => 'badge-success',
                        'update'  => 'badge-warning',
                        'delete'  => 'badge-danger',
                        'approve' => 'badge-success',
                        'reject'  => 'badge-danger',
                        'import'  => 'badge-blue',
                        'test'    => 'badge-blue',
                    ];

                    $badgeClass = $badgeMap[$log->action] ?? 'badge-blue';
                @endphp

                <span class="badge {{ $badgeClass }}">
                    {{ ucfirst($log->action) }}
                </span>
            </td>

            {{-- Model --}}
            <td>
                <code style="font-size:10px;">
                    {{ $log->model ?? '-' }}
                </code>
            </td>

            {{-- Deskripsi --}}
            <td style="white-space:normal;">
                <small>{{ $log->description }}</small>
            </td>

            {{-- IP Address --}}
            <td>
                <small>
                    <code style="font-size:10px;">
                        {{ $log->ip_address ?? '-' }}
                    </code>
                </small>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" style="text-align:center; color:#8492a6; padding:30px;">
                <i class="fas fa-history"
                   style="font-size:24px; display:block; margin-bottom:8px; opacity:.3;">
                </i>
                Belum ada log aktivitas
            </td>
        </tr>
    @endforelse
</tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $logs->links() }}
    </div>
</div>

@if(request('start_date') || request('action'))
<script>document.getElementById('filterPanel').style.display = 'block';</script>
@endif

</x-admin-layout>
