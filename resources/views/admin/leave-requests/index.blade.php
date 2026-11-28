<x-admin-layout title="Persetujuan Izin & Sakit" subtitle="Tinjau dan setujui pengajuan izin dari siswa.">

    @if(session('success'))
        <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="panel" style="padding:0;overflow:hidden;">
        <table>
            <thead>
                <tr>
                    <th style="padding-left:16px;">Siswa</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Alasan</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td style="padding-left:16px;">
                        <div style="font-weight:600;">{{ $req->student->nama_lengkap ?? '-' }}</div>
                        <div style="font-size:11px;color:#8492a6;">{{ $req->student->kelas ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="badge {{ $req->jenis_izin === 'sakit' ? 'badge-danger' : 'badge-blue' }}">
                            {{ ucfirst($req->jenis_izin) }}
                        </span>
                    </td>
                    <td style="font-size:11px;">
                        {{ $req->tanggal_mulai->format('d M Y') }}
                        @if(!$req->tanggal_mulai->isSameDay($req->tanggal_selesai))
                            s/d {{ $req->tanggal_selesai->format('d M Y') }}
                        @endif
                    </td>
                    <td style="font-size:11px;color:#4b5563;max-width:200px;">
                        <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:200px;">{{ $req->alasan }}</div>
                    </td>
                    <td style="text-align:center;">
                        @php
                            $w = match($req->status) {
                                'menunggu'  => 'badge-warning',
                                'disetujui' => 'badge-success',
                                'ditolak'   => 'badge-danger',
                                default     => 'badge-purple',
                            };
                        @endphp
                        <span class="badge {{ $w }}">{{ ucfirst($req->status) }}</span>
                    </td>
                    <td style="text-align:center;">
                        @if($req->status === 'menunggu')
                        <div style="display:flex;justify-content:center;gap:6px;">
                            <form action="{{ route('admin.leave-requests.approve', $req) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-green btn-sm">Setujui</button>
                            </form>
                            <form action="{{ route('admin.leave-requests.reject', $req) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="catatan_admin" value="Ditolak oleh admin">
                                <button type="submit" class="btn btn-sm" style="background:#ef4444;color:white;">Tolak</button>
                            </form>
                        </div>
                        @else
                        <span style="color:#d1d5db;font-size:11px;">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:40px;color:#8492a6;">Belum ada pengajuan izin</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:12px 16px;border-top:1px solid #edf1f7;">{{ $requests->links() }}</div>
    </div>

</x-admin-layout>