<x-bk-layout
    title="Persetujuan Izin"
    subtitle="Setujui atau tolak pengajuan izin/sakit dari siswa"
>
    <x-slot:styles>
        .panel {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-disetujui {
            background: #dcfce7;
            color: #166534;
        }

        .badge-ditolak {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-izin {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-sakit {
            background: #e0e7ff;
            color: #4338ca;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            text-align: left;
            padding: 13px 10px;
            color: #8492a6;
            background: #f7f9fd;
            font-weight: 600;
            border-bottom: 2px solid #e5edf8;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #edf1f7;
        }

        tr:hover {
            background: #f9fbff;
        }

        .btn {
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            border: none;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-approve {
            background: #dcfce7;
            color: #166534;
        }

        .btn-approve:hover {
            background: #bbf7d0;
        }

        .btn-reject {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-reject:hover {
            background: #fecaca;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
        }

        .modal h3 {
            font-size: 18px;
            margin-bottom: 15px;
        }

        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #dce5f2;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            justify-content: flex-end;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        @media (max-width: 900px) {
            .panel {
                padding: 18px;
            }
        }
    </x-slot:styles>

    {{-- Notif sukses sudah ditampilkan oleh x-bk-layout, jadi tidak perlu ditulis lagi di sini --}}

    <div class="panel">
        <h2 style="font-size: 16px; margin-bottom: 20px;">
            <i class="fa-solid fa-list"></i> Daftar Pengajuan Izin
        </h2>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($leaveRequests as $request)
                        <tr>
                            <td>
                                <strong>{{ $request->student->nama_lengkap }}</strong><br>
                                <span class="muted">NIS: {{ $request->student->nis }}</span>
                            </td>

                            <td>{{ $request->student->kelas ?? '-' }}</td>

                            <td>
                                <span class="badge badge-{{ $request->jenis_izin }}">
                                    {{ ucfirst($request->jenis_izin) }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($request->tanggal_mulai)->format('d/m/Y') }}
                                -
                                {{ \Carbon\Carbon::parse($request->tanggal_selesai)->format('d/m/Y') }}
                            </td>

                            <td style="max-width: 200px;">
                                {{ Str::limit($request->alasan, 50) }}
                            </td>

                            <td>
                                <span class="badge badge-{{ $request->status }}">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>

                            <td>
                                @if($request->status == 'menunggu')
                                    <form
                                        action="{{ route('bk.leave-requests.approve', $request->id) }}"
                                        method="POST"
                                        style="display: inline;"
                                    >
                                        @csrf

                                        <button type="submit" class="btn btn-approve">
                                            <i class="fa-solid fa-check"></i> Setujui
                                        </button>
                                    </form>

                                    <button
                                        onclick="showRejectModal({{ $request->id }})"
                                        class="btn btn-reject"
                                    >
                                        <i class="fa-solid fa-times"></i> Tolak
                                    </button>
                                @else
                                    <span class="muted">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #8492a6;">
                                <i class="fa-solid fa-inbox" style="font-size: 32px; display: block; margin-bottom: 10px;"></i>
                                Tidak ada pengajuan izin
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $leaveRequests->links() }}
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <h3>
                <i class="fa-solid fa-times-circle"></i>
                Tolak Pengajuan Izin
            </h3>

            <form id="rejectForm" method="POST">
                @csrf

                <div style="margin: 15px 0;">
                    <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 8px;">
                        Alasan Penolakan *
                    </label>

                    <textarea
                        name="catatan_admin"
                        rows="4"
                        required
                        placeholder="Tuliskan alasan penolakan..."
                    ></textarea>
                </div>

                <div class="modal-actions">
                    <button
                        type="button"
                        class="btn btn-cancel"
                        onclick="hideRejectModal()"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn btn-reject">
                        <i class="fa-solid fa-times"></i> Tolak Izin
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectModal(id) {
            const modal = document.getElementById('rejectModal');
            const form = document.getElementById('rejectForm');

            form.action = `/bk/leave-requests/${id}/reject`;
            modal.classList.add('show');
        }

        function hideRejectModal() {
            const modal = document.getElementById('rejectModal');
            modal.classList.remove('show');
        }

        // Close modal when clicking outside
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideRejectModal();
            }
        });
    </script>

</x-bk-layout>