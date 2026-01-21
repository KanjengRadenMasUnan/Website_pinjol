@extends('admin.layout')

@section('title', 'Review Pinjaman')
@section('page-title', 'Review Pengajuan Pinjaman')

@section('content')
<div class="loans-container">
    {{-- Header Section --}}
    <div class="page-header mb-5">
        <div class="header-content">
            <h1 class="page-title mb-3">Review Pengajuan Pinjaman</h1>
            <p class="page-subtitle text-muted">
                Verifikasi dan kelola pengajuan pinjaman yang menunggu persetujuan.
            </p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-back">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ session('warning') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-x-circle-fill me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Stats Overview --}}
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ $loans->count() }}</h3>
                    <p class="stat-label">Pending Review</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">0</h3>
                    <p class="stat-label">Disetujui</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <div class="stat-icon danger">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">0</h3>
                    <p class="stat-label">Ditolak</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Loans List --}}
    @if($loans->count() > 0)
        <div class="loans-list">
            @foreach($loans as $loan)
                <div class="loan-card mb-4" id="loan-{{ $loan->id }}">
                    {{-- Loan Header --}}
                    <div class="loan-header">
                        <div class="loan-id">
                            <span class="badge bg-secondary">#{{ $loan->id }}</span>
                            <h3 class="loan-title">Pengajuan Pinjaman</h3>
                        </div>
                        <div class="loan-date">
                            <i class="bi bi-calendar me-1"></i>
                            {{ $loan->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    {{-- Loan Details --}}
                    <div class="loan-details">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Pengaju</label>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            {{ substr($loan->user->name, 0, 1) }}
                                        </div>
                                        <div class="user-data">
                                            <strong>{{ $loan->user->name }}</strong>
                                            <span class="kyc-status {{ $loan->user->kyc_status }}">
                                                KYC: {{ ucfirst($loan->user->kyc_status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Jumlah Pinjaman</label>
                                    <div class="loan-amount">
                                        <span class="amount">Rp {{ number_format($loan->amount, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <label>Tenor</label>
                                    <div class="loan-tenor">
                                        <i class="bi bi-calendar-week me-2"></i>
                                        {{ $loan->tenor_months }} Bulan
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <label>Status</label>
                                    <div class="loan-status pending">
                                        <i class="bi bi-clock me-2"></i>
                                        Menunggu Review
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <label>Estimasi Angsuran</label>
                                    <div class="installment-estimate">
                                        <i class="bi bi-calculator me-2"></i>
                                        Rp {{ number_format($loan->amount / $loan->tenor_months, 0, ',', '.') }}/bulan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Admin Actions --}}
                    <div class="loan-actions mt-4">
                        <div class="action-section">
                            <h4 class="section-title">
                                <i class="bi bi-shield-check me-2"></i>
                                Scoring & Approval
                            </h4>
                            <p class="section-subtitle text-muted">
                                Tinjau dan tentukan status pengajuan ini
                            </p>
                        </div>

                        <div class="action-buttons">
                            {{-- Approve Form --}}
                            <form method="POST" action="{{ route('admin.loans.update', $loan) }}" 
                                  class="approve-form" 
                                  data-id="{{ $loan->id }}"
                                  onsubmit="return validateApproveForm(this)">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                
                                <div class="form-group mb-3">
                                    <label class="form-label">Metode Pencairan</label>
                                    <select name="disbursal_method" class="form-select" required>
                                        <option value="">Pilih metode pencairan</option>
                                        <option value="bank_transfer">Transfer Bank</option>
                                        <option value="e_wallet">E-Wallet</option>
                                        <option value="cash_pickup">Penarikan Tunai</option>
                                        <option value="virtual_account">Virtual Account</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-approve">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Setujui & Buat Kontrak
                                </button>
                            </form>

                            {{-- Reject Form --}}
                            <form method="POST" action="{{ route('admin.loans.update', $loan) }}" 
                                  class="reject-form" 
                                  data-id="{{ $loan->id }}"
                                  onsubmit="return validateRejectForm(this)">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                
                                <div class="form-group mb-3">
                                    <label class="form-label">Alasan Penolakan</label>
                                    <textarea name="reason" 
                                              class="form-control" 
                                              rows="2" 
                                              placeholder="Berikan alasan penolakan yang jelas..."
                                              required></textarea>
                                    @error('reason')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-reject">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Tolak Pengajuan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Empty State --}}
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <h3 class="empty-title">Tidak Ada Pengajuan Pending</h3>
            <p class="empty-text text-muted">
                Semua pengajuan pinjaman telah diproses. Tidak ada yang menunggu review saat ini.
            </p>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                <i class="bi bi-house me-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    @endif
</div>

<style>
    .loans-container {
        padding: 0;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: 16px;
        color: #6b7280;
        margin: 8px 0 0 0;
    }

    .btn-back {
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        color: #4b5563;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #e5e7eb;
        color: #374151;
        transform: translateX(-4px);
    }

    /* Alert Messages */
    .alert {
        border-radius: 12px;
        border: none;
        padding: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981, #34d399);
        color: white;
    }

    .alert-warning {
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        color: white;
    }

    .alert-danger {
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: white;
    }

    /* Stats Cards */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }

    .stat-icon.primary {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
    }

    .stat-icon.success {
        background: linear-gradient(135deg, #10b981, #34d399);
    }

    .stat-icon.danger {
        background: linear-gradient(135deg, #ef4444, #f87171);
    }

    .stat-content {
        flex: 1;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px 0;
        line-height: 1;
    }

    .stat-label {
        font-size: 14px;
        color: #6b7280;
        margin: 0;
    }

    /* Loan Card */
    .loan-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        padding: 24px;
        transition: all 0.3s;
    }

    .loan-card:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        border-color: #4f46e5;
    }

    .loan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f3f4f6;
    }

    .loan-id {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .loan-title {
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .loan-date {
        font-size: 14px;
        color: #6b7280;
    }

    /* Loan Details */
    .loan-details {
        background: #f9fafb;
        border-radius: 12px;
        padding: 20px;
    }

    .detail-item {
        margin-bottom: 16px;
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-item label {
        display: block;
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 16px;
    }

    .user-data {
        display: flex;
        flex-direction: column;
    }

    .user-data strong {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
    }

    .kyc-status {
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 20px;
        font-weight: 500;
        display: inline-block;
        width: fit-content;
    }

    .kyc-status.verified {
        background: #dcfce7;
        color: #166534;
    }

    .kyc-status.pending {
        background: #fef3c7;
        color: #d97706;
    }

    .kyc-status.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .loan-amount .amount {
        font-size: 24px;
        font-weight: 700;
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        padding: 8px 16px;
        border-radius: 8px;
        display: inline-block;
    }

    .loan-tenor,
    .loan-status,
    .installment-estimate {
        display: flex;
        align-items: center;
        font-size: 16px;
        font-weight: 500;
        color: #1f2937;
        padding: 8px 12px;
        background: white;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .loan-status.pending {
        background: #fef3c7;
        border-color: #fbbf24;
        color: #d97706;
    }

    /* Loan Actions */
    .loan-actions {
        padding: 24px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .action-section {
        margin-bottom: 24px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
    }

    .section-subtitle {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    .action-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    @media (max-width: 768px) {
        .action-buttons {
            grid-template-columns: 1fr;
        }
    }

    .approve-form,
    .reject-form {
        padding: 20px;
        background: white;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
        display: block;
    }

    .form-select,
    .form-control {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 14px;
        width: 100%;
        transition: all 0.2s;
    }

    .form-select:focus,
    .form-control:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .btn-approve,
    .btn-reject {
        width: 100%;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-approve {
        background: linear-gradient(135deg, #10b981, #34d399);
        color: white;
    }

    .btn-approve:hover {
        background: linear-gradient(135deg, #0da271, #2bc489);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-reject {
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: white;
    }

    .btn-reject:hover {
        background: linear-gradient(135deg, #dc2626, #ef4444);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 20px;
        border: 2px dashed #e5e7eb;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: #9ca3af;
        margin: 0 auto 24px;
    }

    .empty-title {
        font-size: 24px;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 12px 0;
    }

    .empty-text {
        font-size: 16px;
        max-width: 400px;
        margin: 0 auto 24px;
    }

    /* Confirmation Modal */
    .confirmation-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }

    .confirmation-content {
        background: white;
        border-radius: 20px;
        padding: 32px;
        max-width: 400px;
        width: 90%;
        animation: slideUp 0.3s ease;
    }

    .confirmation-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin: 0 auto 20px;
    }

    .confirmation-icon.approve {
        background: linear-gradient(135deg, #10b981, #34d399);
    }

    .confirmation-icon.reject {
        background: linear-gradient(135deg, #ef4444, #f87171);
    }

    .confirmation-title {
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        text-align: center;
        margin: 0 0 12px 0;
    }

    .confirmation-text {
        color: #6b7280;
        text-align: center;
        margin: 0 0 24px 0;
        line-height: 1.5;
    }

    .confirmation-buttons {
        display: flex;
        gap: 12px;
    }

    .confirmation-buttons button {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-confirm {
        background: #4f46e5;
        color: white;
    }

    .btn-cancel {
        background: #f3f4f6;
        color: #4b5563;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 16px;
        }
        
        .page-title {
            font-size: 24px;
        }
        
        .loan-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        
        .action-buttons {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    // Form Validation
    function validateApproveForm(form) {
        const method = form.querySelector('select[name="disbursal_method"]');
        
        if (!method.value) {
            showAlert('warning', 'Harap pilih metode pencairan');
            method.focus();
            return false;
        }
        
        return confirmAction('approve', method.value);
    }

    function validateRejectForm(form) {
        const reason = form.querySelector('textarea[name="reason"]');
        
        if (!reason.value.trim()) {
            showAlert('warning', 'Harap berikan alasan penolakan');
            reason.focus();
            return false;
        }
        
        if (reason.value.trim().length < 10) {
            showAlert('warning', 'Alasan penolakan minimal 10 karakter');
            reason.focus();
            return false;
        }
        
        return confirmAction('reject', reason.value);
    }

    // Confirmation Modal
    function confirmAction(type, detail) {
        const modal = document.createElement('div');
        modal.className = 'confirmation-modal';
        modal.style.display = 'flex';
        
        const icon = type === 'approve' 
            ? '<i class="bi bi-check-circle"></i>' 
            : '<i class="bi bi-x-circle"></i>';
        
        const title = type === 'approve' 
            ? 'Setujui Pengajuan?' 
            : 'Tolak Pengajuan?';
        
        const text = type === 'approve'
            ? `Pinjaman akan disetujui dengan metode pencairan: <strong>${detail}</strong>. Tindakan ini tidak dapat dibatalkan.`
            : `Pengajuan akan ditolak dengan alasan: <strong>${detail.substring(0, 50)}...</strong>. Tindakan ini tidak dapat dibatalkan.`;
        
        modal.innerHTML = `
            <div class="confirmation-content">
                <div class="confirmation-icon ${type}">
                    ${icon}
                </div>
                <h3 class="confirmation-title">${title}</h3>
                <p class="confirmation-text">${text}</p>
                <div class="confirmation-buttons">
                    <button type="button" class="btn-cancel" onclick="this.closest('.confirmation-modal').remove()">
                        Batal
                    </button>
                    <button type="button" class="btn-confirm" onclick="submitConfirmedForm('${type}')">
                        Ya, ${type === 'approve' ? 'Setujui' : 'Tolak'}
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        return false; // Prevent form submission until confirmed
    }

    function submitConfirmedForm(type) {
        const form = document.querySelector(`form[data-id]:has(input[name="action"][value="${type}"])`);
        if (form) {
            form.submit();
        }
    }

    // Alert Function
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show mb-4`;
        alertDiv.setAttribute('role', 'alert');
        alertDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi ${type === 'warning' ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill'} me-2"></i>
                <div>${message}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        document.querySelector('.loans-container').insertBefore(alertDiv, document.querySelector('.page-header').nextSibling);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }

    // Auto-dismiss alerts
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });

        // Add animation to loan cards
        const loanCards = document.querySelectorAll('.loan-card');
        loanCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 + (index * 100));
        });

        // Add form validation listeners
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="bi bi-arrow-repeat spin me-2"></i>Memproses...';
                    submitBtn.disabled = true;
                }
            });
        });
    });

    // Add spin animation for processing
    const style = document.createElement('style');
    style.textContent = `
        .spin {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection