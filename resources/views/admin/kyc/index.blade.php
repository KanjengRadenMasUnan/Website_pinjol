@extends('admin.layout')

@section('title', 'Verifikasi KYC')
@section('page-title', 'Verifikasi KYC')

@section('content')
<div class="kyc-container">
    {{-- Animated Background --}}
    <div class="animated-bg"></div>

    {{-- Page Header --}}
    <div class="page-header mb-5">
        <div class="header-content">
            <h1 class="page-title">
                <i class="bi bi-person-badge me-3"></i>
                Verifikasi KYC
            </h1>
            <p class="page-subtitle">
                Review dan verifikasi data identitas pengguna
            </p>
        </div>
        <div class="header-stats">
            <div class="stat-badge">
                <i class="bi bi-clock-history me-2"></i>
                <span>{{ $usersToVerify->count() ?? 0 }} Pending</span>
            </div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert-card success slide-in">
            <div class="alert-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Berhasil!</div>
                <div class="alert-text">{{ session('success') }}</div>
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert-card warning slide-in">
            <div class="alert-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Perhatian!</div>
                <div class="alert-text">{{ session('warning') }}</div>
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    @endif

    {{-- KYC List --}}
    @if($usersToVerify->count() > 0)
        <div class="kyc-grid">
            @foreach($usersToVerify as $index => $user)
                <div class="kyc-card card-{{ $index % 3 + 1 }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    {{-- Card Header --}}
                    <div class="card-header">
                        <div class="user-profile">
                            <div class="user-avatar">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="online-dot"></div>
                            </div>
                            <div class="user-info">
                                <h3 class="user-name">{{ $user->name }}</h3>
                                <div class="user-meta">
                                    <span class="meta-item">
                                        <i class="bi bi-envelope"></i>
                                        {{ $user->email }}
                                    </span>
                                    <span class="meta-item">
                                        <i class="bi bi-calendar"></i>
                                        {{ $user->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-status">
                            <span class="status-badge pending">
                                <i class="bi bi-clock"></i>
                                Menunggu
                            </span>
                        </div>
                    </div>

                    {{-- KYC Data --}}
                    <div class="card-body">
                        @php
                            $profile = json_decode($user->profile_data, true);
                        @endphp

                        {{-- KTP Photo --}}
                        @if($user->ktp_photo)
                            <div class="data-section" data-aos="zoom-in" data-aos-delay="200">
                                <div class="section-header">
                                    <i class="bi bi-card-image"></i>
                                    <h4>Foto KTP</h4>
                                </div>
                                <div class="ktp-preview">
                                    <div class="ktp-frame">
                                        <img src="{{ asset('storage/' . $user->ktp_photo) }}" 
                                             alt="Foto KTP {{ $user->name }}"
                                             class="ktp-image"
                                             onclick="openImageModal(this.src)">
                                        <div class="ktp-overlay">
                                            <button class="btn-view" onclick="openImageModal(this.parentElement.parentElement.querySelector('img').src)">
                                                <i class="bi bi-zoom-in"></i>
                                                Lihat Detail
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Profile Data --}}
                        <div class="data-section" data-aos="fade-in" data-aos-delay="300">
                            <div class="section-header">
                                <i class="bi bi-person-lines-fill"></i>
                                <h4>Data Lengkap</h4>
                            </div>
                            @if(is_array($profile) && !empty($profile))
                                <div class="data-grid">
                                    @foreach($profile as $key => $value)
                                        @if($value && !is_array($value))
                                            <div class="data-item" data-aos="fade-right" data-aos-delay="{{ $loop->index * 50 + 400 }}">
                                                <div class="data-label">
                                                    <i class="bi bi-dot"></i>
                                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                </div>
                                                <div class="data-value">{{ $value }}</div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-data">
                                    <i class="bi bi-info-circle"></i>
                                    <p>Data KYC tidak ditemukan atau format tidak valid</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="card-footer">
                        <div class="action-buttons">
                            <form method="POST" action="{{ route('admin.kyc.update', $user) }}" 
                                  class="approve-form" onsubmit="return confirmAction('approve', this)">
                                @csrf
                                <input type="hidden" name="action" value="verify">
                                <button type="submit" class="btn-action btn-approve">
                                    <div class="btn-icon">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <div class="btn-text">Setujui</div>
                                    <div class="btn-wave"></div>
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.kyc.update', $user) }}" 
                                  class="reject-form" onsubmit="return confirmAction('reject', this)">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <div class="reject-wrapper">
                                    <div class="input-group">
                                        <i class="bi bi-chat-left-text"></i>
                                        <input type="text" 
                                               name="reason" 
                                               class="form-input"
                                               placeholder="Alasan penolakan..."
                                               required>
                                    </div>
                                    <button type="submit" class="btn-action btn-reject">
                                        <div class="btn-icon">
                                            <i class="bi bi-x-circle"></i>
                                        </div>
                                        <div class="btn-text">Tolak</div>
                                        <div class="btn-wave"></div>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Empty State --}}
        <div class="empty-state" data-aos="zoom-in">
            <div class="empty-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="empty-content">
                <h3>Semua KYC Telah Diproses!</h3>
                <p>Tidak ada pengguna yang membutuhkan verifikasi KYC saat ini.</p>
            </div>
            <div class="empty-action">
                <button class="btn-refresh" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise"></i>
                    Refresh
                </button>
            </div>
        </div>
    @endif

    {{-- Image Modal --}}
    <div class="image-modal" id="imageModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeImageModal()">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="modal-body">
                <img id="modalImage" src="" alt="">
            </div>
        </div>
    </div>
</div>

<style>
    .kyc-container {
        position: relative;
        z-index: 1;
    }

    /* Animated Background */
    .animated-bg {
        position: fixed;
        top: 70px;
        left: 260px;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, 
            rgba(102, 126, 234, 0.05) 0%, 
            rgba(118, 75, 162, 0.05) 25%, 
            rgba(79, 70, 229, 0.05) 50%, 
            rgba(124, 58, 237, 0.05) 75%, 
            rgba(67, 56, 202, 0.05) 100%);
        background-size: 400% 400%;
        animation: gradientBG 20s ease infinite;
        z-index: -1;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        padding: 30px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(79, 70, 229, 0.1);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        animation: slideDown 0.5s ease-out;
    }

    .header-content .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
    }

    .header-content .page-subtitle {
        font-size: 16px;
        color: #64748b;
        margin: 0;
        font-weight: 400;
    }

    .stat-badge {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 15px rgba(79, 70, 229, 0.2);
        animation: pulse 2s infinite;
    }

    /* Alert Cards */
    .alert-card {
        display: flex;
        align-items: center;
        padding: 20px;
        border-radius: 16px;
        margin-bottom: 30px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .alert-card.success {
        border-left: 4px solid #10b981;
        background: linear-gradient(90deg, rgba(16, 185, 129, 0.1), rgba(255, 255, 255, 0.95));
    }

    .alert-card.warning {
        border-left: 4px solid #f59e0b;
        background: linear-gradient(90deg, rgba(245, 158, 11, 0.1), rgba(255, 255, 255, 0.95));
    }

    .alert-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-right: 20px;
        flex-shrink: 0;
    }

    .alert-card.success .alert-icon {
        background: #10b981;
        color: white;
    }

    .alert-card.warning .alert-icon {
        background: #f59e0b;
        color: white;
    }

    .alert-content {
        flex: 1;
    }

    .alert-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
        color: #1e293b;
    }

    .alert-text {
        font-size: 14px;
        color: #64748b;
        line-height: 1.5;
    }

    .alert-close {
        background: none;
        border: none;
        color: #94a3b8;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .alert-close:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #ef4444;
    }

    /* KYC Grid */
    .kyc-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(500px, 1fr));
        gap: 30px;
    }

    /* KYC Card */
    .kyc-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(79, 70, 229, 0.1);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
    }

    .kyc-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.12);
        border-color: rgba(79, 70, 229, 0.2);
    }

    .kyc-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2, #4f46e5, #7c3aed);
        background-size: 400% 100%;
        animation: gradientMove 4s linear infinite;
    }

    .card-1::before { animation-delay: 0s; }
    .card-2::before { animation-delay: -1s; }
    .card-3::before { animation-delay: -2s; }

    .card-header {
        padding: 25px 30px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .user-avatar {
        position: relative;
    }

    .avatar-circle {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        transition: all 0.3s;
    }

    .kyc-card:hover .avatar-circle {
        transform: scale(1.1) rotate(5deg);
    }

    .online-dot {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 12px;
        height: 12px;
        background: #10b981;
        border-radius: 50%;
        border: 2px solid white;
    }

    .user-info {
        flex: 1;
    }

    .user-name {
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 8px 0;
    }

    .user-meta {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .meta-item {
        font-size: 13px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .meta-item i {
        font-size: 14px;
    }

    .card-status .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .status-badge.pending {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .card-body {
        padding: 30px;
    }

    .data-section {
        margin-bottom: 30px;
    }

    .data-section:last-child {
        margin-bottom: 0;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .section-header i {
        width: 40px;
        height: 40px;
        background: rgba(79, 70, 229, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
        font-size: 18px;
    }

    .section-header h4 {
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }

    /* KTP Preview */
    .ktp-preview {
        position: relative;
    }

    .ktp-frame {
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        border: 2px solid rgba(79, 70, 229, 0.1);
        position: relative;
        overflow: hidden;
    }

    .ktp-image {
        width: 100%;
        height: auto;
        border-radius: 8px;
        transition: all 0.3s;
        cursor: pointer;
    }

    .ktp-image:hover {
        transform: scale(1.02);
    }

    .ktp-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s;
        border-radius: 14px;
    }

    .ktp-frame:hover .ktp-overlay {
        opacity: 1;
    }

    .btn-view {
        background: rgba(255, 255, 255, 0.95);
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        color: #4f46e5;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-view:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    /* Data Grid */
    .data-grid {
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid rgba(79, 70, 229, 0.1);
    }

    .data-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .data-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .data-label {
        font-size: 14px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .data-label i {
        color: #4f46e5;
    }

    .data-value {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        text-align: right;
    }

    .empty-data {
        text-align: center;
        padding: 30px;
        color: #94a3b8;
    }

    .empty-data i {
        font-size: 40px;
        margin-bottom: 15px;
        display: block;
    }

    .empty-data p {
        margin: 0;
        font-size: 14px;
    }

    /* Card Footer */
    .card-footer {
        padding: 25px 30px;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
        background: #f8fafc;
    }

    .action-buttons {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 15px;
    }

    .approve-form,
    .reject-form {
        margin: 0;
    }

    .btn-action {
        width: 100%;
        padding: 18px 20px;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .btn-approve {
        background: linear-gradient(135deg, #10b981, #34d399);
        color: white;
    }

    .btn-approve:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }

    .btn-reject {
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: white;
    }

    .btn-reject:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3);
    }

    .btn-wave {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: 0.5s;
    }

    .btn-action:hover .btn-wave {
        left: 100%;
    }

    .reject-wrapper {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 15px;
        align-items: center;
    }

    .input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-group i {
        position: absolute;
        left: 15px;
        color: #94a3b8;
        font-size: 18px;
    }

    .form-input {
        width: 100%;
        padding: 18px 20px 18px 45px;
        border: 2px solid rgba(239, 68, 68, 0.1);
        border-radius: 12px;
        font-size: 14px;
        color: #1e293b;
        background: white;
        transition: all 0.3s;
    }

    .form-input:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 40px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 2px dashed rgba(79, 70, 229, 0.2);
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        color: #4f46e5;
        font-size: 48px;
    }

    .empty-content h3 {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 15px 0;
    }

    .empty-content p {
        font-size: 16px;
        color: #64748b;
        max-width: 400px;
        margin: 0 auto 30px;
        line-height: 1.6;
    }

    .btn-refresh {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-refresh:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
    }

    /* Image Modal */
    .image-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    .modal-content {
        position: relative;
        max-width: 90%;
        max-height: 90%;
    }

    .modal-close {
        position: absolute;
        top: -50px;
        right: 0;
        background: rgba(255, 255, 255, 0.1);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        color: white;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: rotate(90deg);
    }

    .modal-body img {
        max-width: 100%;
        max-height: 80vh;
        border-radius: 10px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    /* Animations */
    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes gradientMove {
        0% { background-position: 0% 0%; }
        100% { background-position: 400% 0%; }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slide-in {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .kyc-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            grid-template-columns: 1fr;
        }
        
        .reject-wrapper {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
            padding: 20px;
        }
        
        .card-header {
            flex-direction: column;
            gap: 20px;
            align-items: flex-start;
        }
        
        .user-profile {
            width: 100%;
        }
        
        .data-grid {
            padding: 15px;
        }
        
        .card-body, .card-footer {
            padding: 20px;
        }
    }
</style>

<script>
    // Confirm action with sweet animation
    function confirmAction(type, form) {
        if (type === 'reject') {
            const reasonInput = form.querySelector('input[name="reason"]');
            if (!reasonInput.value.trim()) {
                // Animate input to show error
                reasonInput.style.borderColor = '#ef4444';
                reasonInput.style.animation = 'shake 0.5s';
                reasonInput.focus();
                
                setTimeout(() => {
                    reasonInput.style.animation = '';
                }, 500);
                return false;
            }
        }
        
        const message = type === 'approve' 
            ? 'Setujui verifikasi KYC untuk pengguna ini?'
            : `Tolak verifikasi KYC dengan alasan: "${form.querySelector('input[name="reason"]').value}"?`;
        
        return confirm(message);
    }

    // Image modal functions
    function openImageModal(src) {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        
        if (modal && modalImg) {
            modalImg.src = src;
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('imageModal');
        if (modal && e.target === modal) {
            closeImageModal();
        }
    });

    // Initialize animations on load
    document.addEventListener('DOMContentLoaded', function() {
        // Add shake animation for input error
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);

        // Auto-remove alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert-card');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateX(20px)';
                alert.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }, 5000);
        });

        // Add hover effect to cards
        const cards = document.querySelectorAll('.kyc-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const avatar = this.querySelector('.avatar-circle');
                if (avatar) {
                    avatar.style.transform = 'scale(1.1) rotate(5deg)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const avatar = this.querySelector('.avatar-circle');
                if (avatar) {
                    avatar.style.transform = 'scale(1) rotate(0deg)';
                }
            });
        });

        // Smooth scroll to top when clicking status badge
        const statusBadges = document.querySelectorAll('.status-badge');
        statusBadges.forEach(badge => {
            badge.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });

        // Add loading effect to buttons
        const buttons = document.querySelectorAll('.btn-action');
        buttons.forEach(button => {
            button.addEventListener('click', function() {
                const wave = this.querySelector('.btn-wave');
                if (wave) {
                    wave.style.left = '100%';
                    setTimeout(() => {
                        wave.style.left = '-100%';
                        wave.style.transition = 'none';
                        setTimeout(() => {
                            wave.style.transition = 'left 0.5s';
                        }, 50);
                    }, 500);
                }
            });
        });
    });
</script>
@endsection