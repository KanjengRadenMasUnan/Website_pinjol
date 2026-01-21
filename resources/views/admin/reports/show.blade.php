@extends('admin.layout')

@section('title', 'Detail Laporan')

@section('content')
<div class="report-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div class="header-content">
            <div class="d-flex align-items-center gap-3">
                <span class="badge-id">#{{ $loan->id }}</span>
                <div>
                    <h1 class="page-title">Detail Status Pinjaman</h1>
                    <p class="page-subtitle">Rincian tagihan, status pembayaran, dan info peminjam.</p>
                </div>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.reports.index') }}" class="btn-back">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        {{-- Side Info: Detail User & Pinjaman --}}
        <div class="col-md-4 mb-4">
            <div class="content-card h-100">
                <div class="card-header-custom">
                    <h3 class="card-title">Info Peminjam</h3>
                </div>
                <div class="p-4">
                    {{-- User Profile --}}
                    <div class="user-profile-large mb-4 text-center">
                        <div class="user-avatar large mx-auto mb-3">
                            {{ substr($loan->user->name, 0, 1) }}
                        </div>
                        <h4 class="font-bold text-gray-800">{{ $loan->user->name }}</h4>
                        <p class="text-muted small">{{ $loan->user->email }}</p>
                        <span class="status-badge {{ $loan->user->kyc_status == 'verified' ? 'success' : 'secondary' }} mt-2">
                            KYC: {{ ucfirst($loan->user->kyc_status) }}
                        </span>
                    </div>

                    <hr class="border-gray-100 my-4">

                    {{-- Financial Summary --}}
                    <div class="finance-summary">
                        <div class="mb-3">
                            <label class="label-muted">Pokok Pinjaman</label>
                            <div class="value-large">Rp {{ number_format($loan->amount, 0, ',', '.') }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="label-muted">Total Tagihan (Wajib Bayar)</label>
                            <div class="value-large text-primary">Rp {{ number_format($loan->total_repayment ?? $loan->amount, 0, ',', '.') }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="label-muted">Total Sudah Dibayar</label>
                            <div class="value-large text-success">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Info: Tabel Cicilan --}}
        <div class="col-md-8 mb-4">
            <div class="content-card h-100">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Simulasi & Riwayat Cicilan</h3>
                    <div class="text-sm text-muted">Tenor: <strong>{{ $loan->tenor_months }} Bulan</strong></div>
                </div>
                
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th class="text-center" width="15%">Bulan Ke</th>
                                <th class="text-end">Tagihan</th>
                                <th class="text-center">Jatuh Tempo</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $sisaUangPembayaran = $totalTerbayar; @endphp

                            @for($i = 1; $i <= $loan->tenor_months; $i++)
                                @php
                                    $isLunas = $sisaUangPembayaran >= $cicilanPerBulan;
                                    if($isLunas) {
                                        $sisaUangPembayaran -= $cicilanPerBulan;
                                        if($sisaUangPembayaran < 0) $sisaUangPembayaran = 0; 
                                    }
                                    $jatuhTempo = \Carbon\Carbon::parse($loan->created_at)->addMonths($i);
                                    $isOverdue = !$isLunas && \Carbon\Carbon::now()->gt($jatuhTempo);
                                @endphp

                                <tr class="{{ $isLunas ? 'bg-success-soft' : ($isOverdue ? 'bg-danger-soft' : '') }}">
                                    <td class="text-center font-weight-bold">#{{ $i }}</td>
                                    <td class="text-end">
                                        Rp {{ number_format($cicilanPerBulan, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center text-muted small">
                                        {{ $jatuhTempo->format('d M Y') }}
                                    </td>
                                    <td class="text-center">
                                        @if($isLunas)
                                            <span class="status-badge success"><i class="bi bi-check-lg"></i> Lunas</span>
                                        @elseif($isOverdue)
                                            <span class="status-badge danger">Menunggak</span>
                                        @else
                                            <span class="badge-soft">Belum Bayar</span>
                                        @endif
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-gray-50 border-top">
                    <p class="text-muted small mb-0">
                        <i class="bi bi-info-circle me-1"></i> 
                        Tabel ini adalah simulasi berdasarkan total uang masuk. Sistem akan otomatis memotong saldo pembayaran ke bulan terlama.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STYLE CSS (Sama persis dengan index untuk konsistensi) --}}
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4f46e5, #7c3aed);
        --bg-gray: #f9fafb;
    }
    .report-container { padding: 0; }
    
    /* Header & Buttons */
    .page-header {
        display: flex; justify-content: space-between; align-items: flex-start;
        margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #e5e7eb;
    }
    .page-title { font-size: 24px; font-weight: 700; color: #1f2937; margin: 0; }
    .page-subtitle { font-size: 14px; color: #6b7280; margin: 4px 0 0 0; }
    
    .badge-id { 
        background: #eef2ff; color: #4f46e5; padding: 4px 12px; 
        border-radius: 8px; font-weight: 700; font-size: 14px; 
    }

    .btn-back {
        background: white; border: 1px solid #e5e7eb; color: #4b5563;
        padding: 10px 20px; border-radius: 10px; text-decoration: none;
        font-weight: 600; font-size: 14px; transition: all 0.2s; display: inline-flex; align-items: center;
    }
    .btn-back:hover { background: #f9fafb; color: #1f2937; transform: translateX(-4px); }

    /* Cards */
    .content-card {
        background: white; border-radius: 16px; border: 1px solid #e5e7eb;
        overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .card-header-custom { padding: 20px 24px; border-bottom: 1px solid #f3f4f6; background: white; }
    .card-title { font-size: 16px; font-weight: 700; margin: 0; color: #1f2937; text-transform: uppercase; letter-spacing: 0.5px; }

    /* User Detail Styling */
    .user-avatar.large {
        width: 80px; height: 80px; background: var(--primary-gradient);
        border-radius: 20px; display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700; font-size: 32px; box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
    }
    .label-muted { font-size: 12px; color: #6b7280; margin-bottom: 4px; display: block; text-transform: uppercase; font-weight: 600; }
    .value-large { font-size: 18px; font-weight: 700; color: #1f2937; }
    .text-primary { color: #4f46e5 !important; }
    .text-success { color: #10b981 !important; }

    /* Table & Status */
    .custom-table { width: 100%; margin-bottom: 0; }
    .custom-table th {
        background: #f9fafb; padding: 12px 24px; font-size: 12px;
        font-weight: 600; text-transform: uppercase; color: #6b7280;
        border-bottom: 1px solid #e5e7eb;
    }
    .custom-table td { padding: 16px 24px; vertical-align: middle; border-bottom: 1px solid #f3f4f6; }
    
    .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
    .status-badge.success { background: #dcfce7; color: #166534; }
    .status-badge.danger { background: #fee2e2; color: #991b1b; }
    .status-badge.secondary { background: #f3f4f6; color: #4b5563; }
    
    .badge-soft { background: #f3f4f6; color: #9ca3af; padding: 4px 10px; border-radius: 6px; font-size: 12px; }
    
    .bg-success-soft { background-color: #f0fdf4; }
    .bg-danger-soft { background-color: #fef2f2; }
</style>
@endsection