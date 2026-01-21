@extends('admin.layout')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="report-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Laporan Keuangan & Pinjaman</h1>
            <p class="page-subtitle">Monitoring status pembayaran, tunggakan, dan arus kas.</p>
        </div>
        <div class="header-actions">
            {{-- Bisa ditambah filter tanggal disini --}}
        </div>
    </div>

    {{-- Stats Overview --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">Rp {{ number_format($loans->sum('amount'), 0, ',', '.') }}</h3>
                    <p class="stat-label">Total Dana Disalurkan</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ $loans->where('status', 'paid')->count() }}</h3>
                    <p class="stat-label">Pinjaman Lunas</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <div class="stat-icon danger">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ $loans->where('is_overdue', true)->count() }}</h3>
                    <p class="stat-label">Terlambat Bayar</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card (Table) --}}
    <div class="content-card">
        <div class="card-header-custom">
            <h3 class="card-title">Daftar Pinjaman Aktif</h3>
        </div>
        
        <div class="table-responsive">
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center">Tenor</th>
                        <th class="text-center">Jatuh Tempo</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans as $loan)
                    <tr class="{{ $loan->is_overdue ? 'row-overdue' : '' }}">
                        <td>
                            <div class="user-info">
                                <div class="user-avatar small">
                                    {{ substr($loan->user->name ?? 'U', 0, 1) }}
                                </div>
                                <div class="user-data">
                                    <strong>{{ $loan->user->name ?? 'User Hilang' }}</strong>
                                    <span class="text-muted small">{{ $loan->user->email ?? '-' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-end font-weight-bold text-primary">
                            Rp {{ number_format($loan->amount, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <span class="badge-soft">{{ $loan->tenor_months }} Bulan</span>
                        </td>
                        <td class="text-center">
                            {{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d M Y') : '-' }}
                        </td>
                        <td class="text-center">
                            @if($loan->is_overdue)
                                <span class="status-badge danger">
                                    <i class="bi bi-clock-history me-1"></i> Menunggak
                                </span>
                                <div class="small text-danger mt-1">+{{ $loan->overdue_days }} Hari</div>
                            @elseif($loan->status == 'paid')
                                <span class="status-badge success">Lunas</span>
                            @elseif($loan->status == 'active')
                                <span class="status-badge active">Berjalan</span>
                            @else
                                <span class="status-badge secondary">{{ ucfirst($loan->status) }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.reports.show', $loan->id) }}" class="btn-action">
                                Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="pagination-wrapper p-3">
            {{ $loans->links() }}
        </div>
    </div>
</div>

{{-- STYLE CSS INTEGRATED --}}
<style>
    /* Menggunakan variabel warna dan style dari referensi */
    :root {
        --primary-gradient: linear-gradient(135deg, #4f46e5, #7c3aed);
        --success-gradient: linear-gradient(135deg, #10b981, #34d399);
        --danger-gradient: linear-gradient(135deg, #ef4444, #f87171);
        --bg-gray: #f9fafb;
    }

    .report-container { padding: 0; }

    /* Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e5e7eb;
    }
    .page-title { font-size: 24px; font-weight: 700; color: #1f2937; margin: 0; }
    .page-subtitle { font-size: 14px; color: #6b7280; margin: 4px 0 0 0; }

    /* Stats Cards */
    .stat-card {
        background: white; border-radius: 16px; padding: 20px;
        border: 1px solid #e5e7eb; display: flex; align-items: center; gap: 16px;
        transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    
    .stat-icon {
        width: 48px; height: 48px; border-radius: 12px; display: flex;
        align-items: center; justify-content: center; font-size: 20px; color: white;
    }
    .stat-icon.primary { background: var(--primary-gradient); }
    .stat-icon.success { background: var(--success-gradient); }
    .stat-icon.danger { background: var(--danger-gradient); }

    .stat-number { font-size: 24px; font-weight: 700; color: #1f2937; margin: 0; }
    .stat-label { font-size: 13px; color: #6b7280; margin: 0; }

    /* Content Card & Table */
    .content-card {
        background: white; border-radius: 16px; border: 1px solid #e5e7eb;
        overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .card-header-custom { padding: 20px 24px; border-bottom: 1px solid #f3f4f6; }
    .card-title { font-size: 18px; font-weight: 600; margin: 0; color: #111827; }

    .custom-table { width: 100%; margin-bottom: 0; }
    .custom-table th {
        background: #f9fafb; padding: 12px 24px; font-size: 12px;
        font-weight: 600; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;
        border-bottom: 1px solid #e5e7eb;
    }
    .custom-table td { padding: 16px 24px; vertical-align: middle; border-bottom: 1px solid #f3f4f6; }
    .custom-table tr:last-child td { border-bottom: none; }
    
    .row-overdue { background-color: #fef2f2; }
    .row-overdue:hover { background-color: #fee2e2 !important; }

    /* User Avatar */
    .user-info { display: flex; align-items: center; gap: 12px; }
    .user-avatar.small {
        width: 36px; height: 36px; background: var(--primary-gradient);
        border-radius: 8px; display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 600; font-size: 14px;
    }
    .user-data { display: flex; flex-direction: column; line-height: 1.3; }

    /* Badges */
    .status-badge {
        padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block;
    }
    .status-badge.danger { background: #fee2e2; color: #991b1b; }
    .status-badge.success { background: #dcfce7; color: #166534; }
    .status-badge.active { background: #dbeafe; color: #1e40af; }
    .badge-soft { background: #f3f4f6; color: #4b5563; padding: 4px 10px; border-radius: 6px; font-size: 12px; }

    /* Buttons */
    .btn-action {
        color: #4f46e5; font-weight: 600; font-size: 13px; text-decoration: none;
        padding: 6px 12px; border-radius: 6px; transition: all 0.2s; background: #eef2ff;
    }
    .btn-action:hover { background: #4f46e5; color: white; }
</style>
@endsection