@extends('layouts.public')

@section('title', 'Profil Akun Saya — Pesona Magetan')
@section('meta_description', 'Kelola informasi profil akun Anda, wisata yang disukai, dan ulasan di Pesona Magetan.')

@push('styles')
<style>
    /* ==========================================================================
       USER PROFILE STYLES — PESONA MAGETAN LUXURY EMERALD THEME
       ========================================================================== */
    .profile-page-wrapper {
        background: linear-gradient(180deg, #0d1e17 0%, #152d24 220px, #f4f7f4 220px, #f4f7f4 100%);
        min-height: 100vh;
        padding-top: 30px;
        padding-bottom: 70px;
    }

    /* Hero Profile Card */
    .profile-hero-card {
        background: #14261F;
        background: linear-gradient(135deg, #183329 0%, #11241c 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 24px;
        padding: 32px;
        color: #fff;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        position: relative;
        overflow: hidden;
    }

    .profile-hero-card::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(200, 155, 60, 0.18) 0%, transparent 70%);
        pointer-events: none;
    }

    .profile-avatar-circle {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent) 0%, #9C7726 100%);
        color: #14261F;
        font-family: 'Fraunces', serif;
        font-size: 2.4rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(200, 155, 60, 0.35);
        border: 4px solid rgba(255, 255, 255, 0.15);
        flex-shrink: 0;
    }

    .profile-stat-box {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.2s, background 0.2s;
    }

    .profile-stat-box:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateY(-2px);
    }

    .profile-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    /* Nav Pills */
    .profile-nav-pills {
        display: flex;
        gap: 8px;
        background: #fff;
        padding: 8px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8e3;
        flex-wrap: wrap;
    }

    .profile-nav-pills .nav-link {
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.92rem;
        padding: 10px 18px;
        border-radius: 12px;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        border: none;
        background: transparent;
    }

    .profile-nav-pills .nav-link:hover {
        color: var(--primary);
        background: #eef4f0;
    }

    .profile-nav-pills .nav-link.active {
        color: #fff;
        background: var(--primary);
        box-shadow: 0 4px 14px rgba(31, 58, 52, 0.25);
    }

    .profile-nav-pills .nav-link .badge {
        font-size: 0.72rem;
        padding: 3px 8px;
    }

    /* Card Panels */
    .profile-content-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e5ece6;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
        padding: 32px;
        margin-top: 24px;
    }

    .profile-section-title {
        font-family: 'Fraunces', serif;
        font-size: 1.4rem;
        color: var(--primary-dark);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile-section-desc {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 24px;
    }

    /* Inputs */
    .profile-input-group {
        position: relative;
    }

    .profile-input-group i.input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #8c9b93;
        font-size: 1rem;
        pointer-events: none;
    }

    .profile-input {
        padding: 12px 16px 12px 45px;
        border-radius: 12px;
        border: 1.5px solid #d4ded7;
        font-size: 0.95rem;
        color: var(--text-dark);
        transition: all 0.2s;
        width: 100%;
        background: #fafbfa;
    }

    .profile-input:focus {
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(31, 58, 52, 0.12);
        outline: none;
    }

    /* Wishlist Cards in Profile */
    .profile-wishlist-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e1e9e3;
        overflow: hidden;
        transition: transform 0.3s cubic-bezier(0.2, 0.6, 0.2, 1), box-shadow 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .profile-wishlist-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(20, 38, 31, 0.1);
        border-color: var(--accent);
    }

    .profile-wishlist-img-box {
        position: relative;
        height: 180px;
        overflow: hidden;
        background: #0d1e17;
    }

    .profile-wishlist-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .profile-wishlist-card:hover .profile-wishlist-img {
        transform: scale(1.08);
    }

    .profile-wishlist-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(15, 34, 26, 0.85);
        backdrop-filter: blur(8px);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .profile-wishlist-btn-remove {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        color: #dc3545;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.2s;
        cursor: pointer;
    }

    .profile-wishlist-btn-remove:hover {
        background: #dc3545;
        color: #fff;
        transform: scale(1.1);
    }

    .profile-wishlist-body {
        padding: 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Review Card */
    .profile-review-card {
        background: #fafbfa;
        border: 1px solid #e2ece4;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
        transition: all 0.2s;
    }

    .profile-review-card:hover {
        background: #fff;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        border-color: #cbdad0;
    }

    .profile-review-reply {
        background: #eef5f0;
        border-left: 3px solid var(--accent);
        border-radius: 0 12px 12px 0;
        padding: 12px 16px;
        margin-top: 12px;
    }

    /* Buttons */
    .btn-profile-save {
        background: var(--primary);
        color: #fff;
        font-weight: 600;
        padding: 12px 28px;
        border-radius: 12px;
        border: none;
        transition: all 0.25s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-profile-save:hover {
        background: var(--primary-dark);
        color: var(--accent);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(20, 38, 31, 0.2);
    }

    .empty-state-box {
        text-align: center;
        padding: 48px 20px;
        color: var(--text-muted);
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #f0f5f2;
        color: #8c9b93;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin: 0 auto 16px;
    }
</style>
@endpush

@section('content')
<div class="profile-page-wrapper">
    <div class="container py-4">

        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb" style="font-size: 0.88rem;">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="text-white-50 text-decoration-none">
                        <i class="fa-solid fa-house me-1"></i>Beranda
                    </a>
                </li>
                <li class="breadcrumb-item active text-white" aria-current="page">
                    Profil Pengguna
                </li>
            </ol>
        </nav>

        {{-- Hero Profile Summary Card --}}
        <div class="profile-hero-card mb-4" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-3">
                        <div class="profile-avatar-circle">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div style="min-width: 0;">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h2 class="mb-0 text-white" style="font-size: 1.6rem;">{{ $user->name }}</h2>
                                <span class="badge" style="background: rgba(200, 155, 60, 0.25); color: var(--accent); border: 1px solid rgba(200, 155, 60, 0.5); font-size: 0.75rem;">
                                    <i class="fa-solid fa-shield-check me-1"></i>{{ $user->getRoleNames()->first() ?? 'Wisatawan' }}
                                </span>
                            </div>
                            <div class="text-white-50 small mb-2 d-flex align-items-center gap-2">
                                <span><i class="fa-regular fa-envelope me-1"></i>{{ $user->email }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-white-50 small">
                                <span class="badge bg-dark bg-opacity-50 text-white-50 rounded-pill px-3 py-1">
                                    <i class="fa-regular fa-calendar-check me-1 text-accent"></i>Bergabung: {{ $user->created_at ? $user->created_at->format('d M Y') : 'Member Baru' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quick Stats Box --}}
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="profile-stat-box" onclick="switchToTab('tab-wishlist')" style="cursor: pointer;" title="Klik untuk kelola wisata disukai">
                                <div class="profile-stat-icon" style="background: rgba(255, 107, 107, 0.15); color: #ff6b6b;">
                                    <i class="fa-solid fa-heart"></i>
                                </div>
                                <div>
                                    <div class="fw-bold fs-4 text-white wishlist-count-display">{{ $wishlist->count() }}</div>
                                    <div class="text-white-50 small">Wisata Disukai</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="profile-stat-box" onclick="switchToTab('tab-reviews')" style="cursor: pointer;" title="Klik untuk lihat ulasan saya">
                                <div class="profile-stat-icon" style="background: rgba(251, 191, 36, 0.15); color: #fbbf24;">
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <div>
                                    <div class="fw-bold fs-4 text-white">{{ $ratings->count() }}</div>
                                    <div class="text-white-50 small">Ulasan Diberikan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Nav Tabs --}}
        <div class="profile-nav-pills mb-3" id="profileTabList" role="tablist">
            <button class="nav-link active" id="tab-info-btn" data-bs-toggle="pill" data-bs-target="#tab-info" type="button" role="tab">
                <i class="fa-solid fa-user-pen"></i>Informasi Profil
            </button>
            <button class="nav-link" id="tab-wishlist-btn" data-bs-toggle="pill" data-bs-target="#tab-wishlist" type="button" role="tab">
                <i class="fa-solid fa-heart text-danger"></i>Wisata Disukai
                <span class="badge bg-danger rounded-pill wishlist-count-display">{{ $wishlist->count() }}</span>
            </button>
            <button class="nav-link" id="tab-reviews-btn" data-bs-toggle="pill" data-bs-target="#tab-reviews" type="button" role="tab">
                <i class="fa-solid fa-star text-warning"></i>Riwayat Ulasan
                <span class="badge bg-warning text-dark rounded-pill">{{ $ratings->count() }}</span>
            </button>
            <button class="nav-link" id="tab-security-btn" data-bs-toggle="pill" data-bs-target="#tab-security" type="button" role="tab">
                <i class="fa-solid fa-shield-halved text-primary"></i>Keamanan Akun
            </button>
        </div>

        {{-- Flash Alerts --}}
        @if (session('status') === 'profile-updated' || session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-3 py-3 px-4 mb-4" role="alert" style="background:#e8f7ee; color:#186c38;">
                <i class="fa-solid fa-circle-check fs-4 text-success"></i>
                <div class="flex-grow-1">
                    <strong>Berhasil!</strong> {{ session('success') ?? 'Informasi profil Anda berhasil diperbarui.' }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('status') === 'password-updated' || session('success_password'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-3 py-3 px-4 mb-4" role="alert" style="background:#e8f7ee; color:#186c38;">
                <i class="fa-solid fa-lock-open fs-4 text-success"></i>
                <div class="flex-grow-1">
                    <strong>Berhasil!</strong> {{ session('success_password') ?? 'Kata sandi Anda berhasil diperbarui.' }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-3 py-3 px-4 mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation fs-4 text-danger"></i>
                <div class="flex-grow-1">
                    <strong>Terjadi Kesalahan!</strong> Silakan periksa kembali formulir yang telah Anda isi di bawah.
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Tab Content Panes --}}
        <div class="tab-content" id="profileTabContent">

            {{-- 1. TAB INFORMASI PROFIL --}}
            <div class="tab-pane fade show active" id="tab-info" role="tabpanel">
                <div class="profile-content-card">
                    <div class="row">
                        <div class="col-lg-8">
                            <h3 class="profile-section-title">
                                <i class="fa-solid fa-user-pen" style="color:var(--accent);"></i>Ubah Informasi Profil
                            </h3>
                            <p class="profile-section-desc">
                                Perbarui nama akun dan alamat email akun Anda. Pastikan informasi tetap akurat.
                            </p>

                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('patch')

                                {{-- Nama Akun --}}
                                <div class="mb-4">
                                    <label for="name" class="form-label fw-bold small text-dark mb-2">
                                        Nama Lengkap / Nama Akun <span class="text-danger">*</span>
                                    </label>
                                    <div class="profile-input-group">
                                        <i class="fa-solid fa-user input-icon"></i>
                                        <input type="text"
                                               name="name"
                                               id="name"
                                               class="profile-input @error('name') is-invalid @enderror"
                                               value="{{ old('name', $user->name) }}"
                                               placeholder="Masukkan nama lengkap Anda"
                                               required
                                               autocomplete="name">
                                    </div>
                                    @error('name')
                                        <div class="text-danger small mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted small mt-1">Nama ini akan ditampilkan pada ulasan dan ucapan selamat datang di situs.</div>
                                </div>

                                {{-- Email --}}
                                <div class="mb-4">
                                    <label for="email" class="form-label fw-bold small text-dark mb-2">
                                        Alamat Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="profile-input-group">
                                        <i class="fa-solid fa-envelope input-icon"></i>
                                        <input type="email"
                                               name="email"
                                               id="email"
                                               class="profile-input @error('email') is-invalid @enderror"
                                               value="{{ old('email', $user->email) }}"
                                               placeholder="contoh: nama@email.com"
                                               required
                                               autocomplete="email">
                                    </div>
                                    @error('email')
                                        <div class="text-danger small mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted small mt-1">Digunakan untuk login dan verifikasi akun Anda.</div>
                                </div>

                                <div class="d-flex align-items-center gap-3 pt-2">
                                    <button type="submit" class="btn-profile-save">
                                        <i class="fa-solid fa-floppy-disk"></i>Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Tips Box --}}
                        <div class="col-lg-4 mt-4 mt-lg-0">
                            <div class="p-4 rounded-4" style="background:#f4f7f4; border:1px solid #e1e9e3;">
                                <h5 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2" style="font-size:1.05rem;">
                                    <i class="fa-solid fa-lightbulb text-warning"></i>Tips Profil
                                </h5>
                                <ul class="list-unstyled text-muted small mb-0 d-flex flex-column gap-3">
                                    <li class="d-flex align-items-start gap-2">
                                        <i class="fa-solid fa-check text-success mt-1"></i>
                                        <span>Gunakan nama asli atau nama panggilan yang sopan agar mudah dikenali di ulasan.</span>
                                    </li>
                                    <li class="d-flex align-items-start gap-2">
                                        <i class="fa-solid fa-check text-success mt-1"></i>
                                        <span>Pastikan email selalu aktif untuk kemudahan pemulihan kata sandi.</span>
                                    </li>
                                    <li class="d-flex align-items-start gap-2">
                                        <i class="fa-solid fa-check text-success mt-1"></i>
                                        <span>Anda dapat mengelola destinasi wisata favorit di tab <strong>Wisata Disukai</strong> kapan pun.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. TAB KELOLA WISATA DISUKAI (WISHLIST) --}}
            <div class="tab-pane fade" id="tab-wishlist" role="tabpanel">
                <div class="profile-content-card">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                        <div>
                            <h3 class="profile-section-title">
                                <i class="fa-solid fa-heart text-danger"></i>Kelola Wisata Disukai
                            </h3>
                            <p class="profile-section-desc mb-0">
                                Daftar destinasi wisata yang Anda simpan sebagai favorit. Anda dapat mengunjunginya atau menghapusnya langsung dari sini.
                            </p>
                        </div>
                        <a href="{{ route('public.wisata') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 fw-semibold">
                            <i class="fa-solid fa-compass me-1"></i>Jelajahi Wisata Lainnya
                        </a>
                    </div>

                    <div id="wishlist-container">
                        @if ($wishlist->count() > 0)
                            <div class="row g-4" id="wishlist-grid">
                                @foreach ($wishlist as $wisata)
                                    <div class="col-md-6 col-lg-4" id="wishlist-item-{{ $wisata->id }}">
                                        <div class="profile-wishlist-card">
                                            <div class="profile-wishlist-img-box">
                                                @if ($wisata->thumbnail)
                                                    <img src="{{ asset('storage/' . $wisata->thumbnail) }}" alt="{{ $wisata->nama }}" class="profile-wishlist-img" loading="lazy">
                                                @else
                                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50" style="background:#13281e;">
                                                        <i class="fa-regular fa-image fs-1"></i>
                                                    </div>
                                                @endif

                                                <span class="profile-wishlist-badge">
                                                    {{ $wisata->kategori ?? 'Wisata' }}
                                                </span>

                                                {{-- Tombol Hapus Cepat dari Wishlist --}}
                                                <button type="button"
                                                        class="profile-wishlist-btn-remove"
                                                        onclick="removeWishlist({{ $wisata->id }}, '{{ addslashes($wisata->nama) }}')"
                                                        title="Hapus dari daftar disukai">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>

                                            <div class="profile-wishlist-body">
                                                <div>
                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                        <span class="text-muted small">
                                                            <i class="fa-solid fa-location-dot me-1 text-danger"></i>{{ $wisata->kecamatan ?? 'Magetan' }}
                                                        </span>
                                                        <span class="badge bg-warning text-dark small fw-bold">
                                                            <i class="fa-solid fa-star me-1"></i>{{ number_format($wisata->ratings_avg_rating ?? 5.0, 1) }}
                                                        </span>
                                                    </div>
                                                    <h5 class="fw-bold mb-2 text-dark" style="font-size:1.05rem;">
                                                        <a href="{{ route('public.wisata.detail', $wisata->slug) }}" class="text-dark text-decoration-none text-truncate d-block">
                                                            {{ $wisata->nama }}
                                                        </a>
                                                    </h5>
                                                    <p class="text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                                                        {{ Str::limit(strip_tags($wisata->deskripsi), 90) }}
                                                    </p>
                                                </div>

                                                <div class="pt-2 border-top border-light d-flex align-items-center justify-content-between">
                                                    <span class="small fw-bold text-success">
                                                        Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}
                                                    </span>
                                                    <a href="{{ route('public.wisata.detail', $wisata->slug) }}" class="btn btn-sm btn-primary-custom" style="padding:5px 14px; border-radius:8px; font-size:0.8rem;">
                                                        Buka Detail <i class="fa-solid fa-arrow-right ms-1"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state-box" id="wishlist-empty-state">
                                <div class="empty-state-icon">
                                    <i class="fa-regular fa-heart"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-2">Belum Ada Wisata Disukai</h4>
                                <p class="text-muted mb-4" style="max-width: 420px; margin-inline: auto;">
                                    Jelajahi ragam destinasi eksotis di Magetan dan klik tombol suka ❤️ untuk menyimpannya di sini.
                                </p>
                                <a href="{{ route('public.wisata') }}" class="btn-profile-save">
                                    <i class="fa-solid fa-compass"></i>Mulai Eksplorasi Wisata
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 3. TAB RIWAYAT ULASAN SAYA --}}
            <div class="tab-pane fade" id="tab-reviews" role="tabpanel">
                <div class="profile-content-card">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                        <div>
                            <h3 class="profile-section-title">
                                <i class="fa-solid fa-star text-warning"></i>Riwayat Ulasan & Rating Saya
                            </h3>
                            <p class="profile-section-desc mb-0">
                                Seluruh ulasan dan penilaian yang telah Anda berikan untuk destinasi wisata di Kabupaten Magetan.
                            </p>
                        </div>
                    </div>

                    @if ($ratings->count() > 0)
                        <div class="row g-3">
                            @foreach ($ratings as $rating)
                                <div class="col-12">
                                    <div class="profile-review-card">
                                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-2">
                                            <div>
                                                @if ($rating->wisata)
                                                    <h5 class="fw-bold mb-1">
                                                        <a href="{{ route('public.wisata.detail', $rating->wisata->slug) }}" class="text-dark text-decoration-none">
                                                            <i class="fa-solid fa-map-pin text-danger me-1"></i>{{ $rating->wisata->nama }}
                                                        </a>
                                                    </h5>
                                                @else
                                                    <h5 class="fw-bold mb-1 text-muted">Destinasi Wisata</h5>
                                                @endif
                                                <div class="small text-muted">
                                                    <i class="fa-regular fa-clock me-1"></i>Ditulis pada {{ $rating->created_at ? $rating->created_at->format('d M Y, H:i') : '-' }}
                                                </div>
                                            </div>

                                            {{-- Bintang Rating --}}
                                            <div class="d-flex align-items-center gap-1">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fa-solid fa-star {{ $i <= $rating->rating ? 'text-warning' : 'text-secondary text-opacity-25' }}" style="font-size:0.95rem;"></i>
                                                @endfor
                                                <span class="ms-1 fw-bold text-dark">{{ $rating->rating }}.0</span>
                                            </div>
                                        </div>

                                        {{-- Teks Komentar --}}
                                        <p class="text-dark mb-0 mt-2" style="font-size:0.95rem; line-height:1.5;">
                                            "{!! nl2br(e($rating->komentar)) !!}"
                                        </p>

                                        {{-- Balasan Pengelola / Admin --}}
                                        @if ($rating->admin_reply)
                                            <div class="profile-review-reply">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge" style="background:var(--primary); color:#fff; font-size:0.7rem;">
                                                        <i class="fa-solid fa-reply me-1"></i>Tanggapan Pengelola
                                                    </span>
                                                    @if ($rating->admin_replied_at)
                                                        <span class="text-muted" style="font-size:0.75rem;">
                                                            {{ $rating->admin_replied_at->format('d M Y') }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="text-dark small" style="font-style: italic;">
                                                    "{{ $rating->admin_reply }}"
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state-box">
                            <div class="empty-state-icon">
                                <i class="fa-regular fa-comment-dots"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">Belum Ada Ulasan Diberikan</h4>
                            <p class="text-muted mb-4" style="max-width: 420px; margin-inline: auto;">
                                Anda belum pernah memberikan ulasan atau rating. Bagikan pengalaman liburan Anda di Magetan untuk membantu wisatawan lain!
                            </p>
                            <a href="{{ route('public.wisata') }}" class="btn-profile-save">
                                <i class="fa-solid fa-pen-to-square"></i>Beri Ulasan Wisata
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 4. TAB KEAMANAN AKUN --}}
            <div class="tab-pane fade" id="tab-security" role="tabpanel">
                <div class="profile-content-card">
                    <div class="row">
                        <div class="col-lg-8">
                            <h3 class="profile-section-title">
                                <i class="fa-solid fa-lock" style="color:var(--accent);"></i>Ganti Kata Sandi
                            </h3>
                            <p class="profile-section-desc">
                                Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.
                            </p>

                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                @method('put')

                                {{-- Password Saat Ini --}}
                                <div class="mb-3">
                                    <label for="current_password" class="form-label fw-bold small text-dark mb-2">
                                        Kata Sandi Saat Ini <span class="text-danger">*</span>
                                    </label>
                                    <div class="profile-input-group">
                                        <i class="fa-solid fa-key input-icon"></i>
                                        <input type="password"
                                               name="current_password"
                                               id="current_password"
                                               class="profile-input @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                                               placeholder="Masukkan kata sandi lama Anda"
                                               required
                                               autocomplete="current-password">
                                    </div>
                                    @if($errors->updatePassword->has('current_password'))
                                        <div class="text-danger small mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $errors->updatePassword->first('current_password') }}</div>
                                    @endif
                                </div>

                                {{-- Password Baru --}}
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-bold small text-dark mb-2">
                                        Kata Sandi Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="profile-input-group">
                                        <i class="fa-solid fa-lock input-icon"></i>
                                        <input type="password"
                                               name="password"
                                               id="password"
                                               class="profile-input @if($errors->updatePassword->has('password')) is-invalid @endif"
                                               placeholder="Minimal 8 karakter"
                                               required
                                               autocomplete="new-password">
                                    </div>
                                    @if($errors->updatePassword->has('password'))
                                        <div class="text-danger small mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $errors->updatePassword->first('password') }}</div>
                                    @endif
                                </div>

                                {{-- Konfirmasi Password Baru --}}
                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label fw-bold small text-dark mb-2">
                                        Ulangi Kata Sandi Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="profile-input-group">
                                        <i class="fa-solid fa-shield-check input-icon"></i>
                                        <input type="password"
                                               name="password_confirmation"
                                               id="password_confirmation"
                                               class="profile-input @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                                               placeholder="Ulangi kata sandi baru"
                                               required
                                               autocomplete="new-password">
                                    </div>
                                    @if($errors->updatePassword->has('password_confirmation'))
                                        <div class="text-danger small mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $errors->updatePassword->first('password_confirmation') }}</div>
                                    @endif
                                </div>

                                <button type="submit" class="btn-profile-save">
                                    <i class="fa-solid fa-key"></i>Perbarui Kata Sandi
                                </button>
                            </form>

                            <hr class="my-5" style="border-color:#e2ece4;">

                            {{-- Danger Zone: Hapus Akun --}}
                            <div class="p-4 rounded-4" style="background:#fff3f3; border:1px solid #ffd4d4;">
                                <h5 class="fw-bold text-danger mb-2 d-flex align-items-center gap-2" style="font-size:1.05rem;">
                                    <i class="fa-solid fa-triangle-exclamation"></i>Zona Berbahaya: Hapus Akun
                                </h5>
                                <p class="text-muted small mb-3">
                                    Setelah akun Anda dihapus, seluruh data profil dan riwayat aktivitas Anda akan dihapus secara permanen.
                                </p>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                                    <i class="fa-solid fa-trash-can me-1"></i>Hapus Akun Saya
                                </button>
                            </div>
                        </div>

                        {{-- Info Sesi --}}
                        <div class="col-lg-4 mt-4 mt-lg-0">
                            <div class="p-4 rounded-4" style="background:#f4f7f4; border:1px solid #e1e9e3;">
                                <h5 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2" style="font-size:1.05rem;">
                                    <i class="fa-solid fa-shield-halved text-success"></i>Status Keamanan
                                </h5>
                                <div class="d-flex flex-column gap-2 small text-muted">
                                    <div class="d-flex justify-content-between py-1 border-bottom border-light">
                                        <span>Status Akun:</span>
                                        <span class="badge bg-success">Aktif & Aman</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-1 border-bottom border-light">
                                        <span>Metode Login:</span>
                                        <strong class="text-dark">Email & Password</strong>
                                    </div>
                                    <div class="d-flex justify-content-between py-1">
                                        <span>Terakhir Diperbarui:</span>
                                        <strong class="text-dark">{{ $user->updated_at ? $user->updated_at->format('d M Y') : '-' }}</strong>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3 py-2 fw-semibold" style="font-size:0.88rem;">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i>Keluar dari Akun
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> {{-- End tab-content --}}

    </div>
</div>

{{-- MODAL HAPUS AKUN --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white py-3">
                <h5 class="modal-title fw-bold" id="deleteAccountModalLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Konfirmasi Hapus Akun
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">
                        Apakah Anda yakin ingin menghapus akun? Masukkan kata sandi akun Anda untuk mengonfirmasi tindakan ini secara permanen.
                    </p>
                    <div class="profile-input-group">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password"
                               name="password"
                               id="modal_delete_password"
                               class="profile-input"
                               placeholder="Masukkan kata sandi Anda"
                               required>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-3 px-3 fw-bold">
                        <i class="fa-solid fa-trash me-1"></i>Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tab switching helper
    function switchToTab(tabId) {
        const triggerEl = document.querySelector(`button[data-bs-target="#${tabId}"]`);
        if (triggerEl) {
            const tab = new bootstrap.Tab(triggerEl);
            tab.show();
            window.location.hash = tabId.replace('tab-', '');
        }
    }

    // Auto select tab from URL hash if provided
    document.addEventListener('DOMContentLoaded', function () {
        const hash = window.location.hash.replace('#', '');
        if (hash) {
            const targetBtn = document.getElementById(`tab-${hash}-btn`);
            if (targetBtn) {
                const tab = new bootstrap.Tab(targetBtn);
                tab.show();
            }
        }

        // Check if there are password errors, open security tab
        @if ($errors->updatePassword->any())
            switchToTab('tab-security');
        @endif
    });

    // Remove wishlist via AJAX
    function removeWishlist(wisataId, wisataName) {
        if (!confirm(`Hapus "${wisataName}" dari daftar wisata disukai?`)) {
            return;
        }

        const token = document.querySelector('meta[name="csrf-token"]') ?
                      document.querySelector('meta[name="csrf-token"]').getAttribute('content') :
                      '{{ csrf_token() }}';

        fetch(`/wisata/${wisataId}/wishlist`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Animate card removal
                const itemCard = document.getElementById(`wishlist-item-${wisataId}`);
                if (itemCard) {
                    itemCard.style.transition = 'all 0.35s ease';
                    itemCard.style.opacity = '0';
                    itemCard.style.transform = 'scale(0.85)';
                    setTimeout(() => {
                        itemCard.remove();

                        // Check if grid is now empty
                        const remaining = document.querySelectorAll('#wishlist-grid > div');
                        if (remaining.length === 0) {
                            const grid = document.getElementById('wishlist-grid');
                            if (grid) grid.remove();

                            const container = document.getElementById('wishlist-container');
                            if (container) {
                                container.innerHTML = `
                                    <div class="empty-state-box" id="wishlist-empty-state">
                                        <div class="empty-state-icon">
                                            <i class="fa-regular fa-heart"></i>
                                        </div>
                                        <h4 class="fw-bold text-dark mb-2">Belum Ada Wisata Disukai</h4>
                                        <p class="text-muted mb-4" style="max-width: 420px; margin-inline: auto;">
                                            Jelajahi ragam destinasi eksotis di Magetan dan klik tombol suka ❤️ untuk menyimpannya di sini.
                                        </p>
                                        <a href="{{ route('public.wisata') }}" class="btn-profile-save">
                                            <i class="fa-solid fa-compass"></i>Mulai Eksplorasi Wisata
                                        </a>
                                    </div>
                                `;
                            }
                        }
                    }, 350);
                }

                // Update counts on page
                const newCount = data.user_count;
                document.querySelectorAll('.wishlist-count-display').forEach(el => {
                    el.textContent = newCount;
                });
                document.querySelectorAll('.navbar-wishlist-count').forEach(el => {
                    el.textContent = newCount;
                });
            } else {
                alert(data.message || 'Gagal menghapus dari wisata disukai.');
            }
        })
        .catch(err => {
            console.error('Error removing wishlist item:', err);
            alert('Terjadi kesalahan saat memproses permintaan.');
        });
    }
</script>
@endpush
