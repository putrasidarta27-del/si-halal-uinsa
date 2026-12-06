@extends('layouts.dashboard')

@section('title', 'Catatan Perbaikan • SI-HALAL')

@section('extra-css')
    <style>
        .catatan-index-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .catatan-index-table th,
        .catatan-index-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #E8EEE9;
            text-align: left;
        }
        .catatan-index-table th {
            color: #6A7C70;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
    </style>
@endsection

@section('content')
    <div class="breadcrumb-row">
        <a href="{{ route('auditor.dashboard') }}">Dashboard</a>
        <span class="breadcrumb-separator">/</span>
        <span>Catatan Perbaikan</span>
    </div>

    <div class="welcome-row">
        <div class="welcome-text">
            <h2>Catatan Perbaikan</h2>
            <p>Pilih penugasan untuk melihat temuan dan tindak lanjut pemeriksaan.</p>
        </div>
    </div>

    <div class="card" style="padding: 20px;">
        <form method="GET" action="{{ route('auditor.catatan.index') }}" style="display: flex; gap: 10px; margin-bottom: 18px;">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nomor pengajuan, pelaku usaha, atau produk"
                aria-label="Cari catatan perbaikan"
                style="flex: 1; min-width: 180px; padding: 10px 12px; border: 1px solid #D6E0D8; border-radius: 6px;"
            >
            <button type="submit" class="btn-action-primary">Cari</button>
        </form>

        <div style="overflow-x: auto;">
            <table class="catatan-index-table">
                <thead>
                    <tr>
                        <th>Nomor Pengajuan</th>
                        <th>Pelaku Usaha</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penugasanList as $penugasan)
                        <tr>
                            <td style="font-weight: 600;">{{ $penugasan->nomor_pengajuan }}</td>
                            <td>{{ $penugasan->nama_usaha }}</td>
                            <td>{{ $penugasan->nama_produk ?: '—' }}</td>
                            <td>{{ $penugasan->status_pengajuan }}</td>
                            <td style="text-align: right;">
                                <a href="{{ route('auditor.catatan.show', $penugasan->id_penugasan) }}" class="btn-table-action">
                                    Lihat Catatan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 32px; color: #6A7C70;">
                                @if ($search !== '')
                                    Tidak ada catatan yang cocok dengan pencarian.
                                @else
                                    Belum ada penugasan yang memerlukan perbaikan.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($penugasanList->hasPages())
            <div style="margin-top: 16px;">
                {{ $penugasanList->links() }}
            </div>
        @endif
    </div>
@endsection
