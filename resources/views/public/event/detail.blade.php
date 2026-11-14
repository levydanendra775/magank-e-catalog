@extends('layouts.public')
@section('title', $event->judul.' — Pesona Magetan')
@section('content')

@php
    $isExpired = $event->tanggal->isPast() && !$event->tanggal->isToday();
    $isToday   = $event->tanggal->isToday();
@endphp

<div style="background:linear-gradient(135deg, var(--primary-dark), var(--primary));padding:60px 0;">
    <div class="container text-white">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,255,255,0.5);">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white text-decoration-none opacity-75">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.event') }}" class="text-white text-decoration-none opacity-75">Event</a></li>
                <li class="breadcrumb-item active text-white">Detail</li>
            </ol>
        </nav>

        {{-- Status Badge di Header Detail --}}
        <div class="mb-2">
            @if ($isExpired)
                <span class="badge px-3 py-2 rounded-pill" style="background:rgba(220,53,69,0.9);color:#fff;font-size:0.78rem;font-weight:700;border:1px solid rgba(255,255,255,0.25);box-shadow:0 4px 12px rgba(0,0,0,0.25);">
                    <i class="fa-solid fa-clock-rotate-left me-1.5"></i> Event Sudah Terlewat / Selesai
                </span>
            @elseif ($isToday)
                <span class="badge px-3 py-2 rounded-pill" style="background:rgba(234,179,8,0.95);color:#14261F;font-size:0.78rem;font-weight:800;border:1px solid rgba(255,255,255,0.3);box-shadow:0 4px 12px rgba(0,0,0,0.25);">
                    <i class="fa-solid fa-bolt me-1.5 text-danger"></i> Sedang Berlangsung Hari Ini
                </span>
            @else
                <span class="badge px-3 py-2 rounded-pill" style="background:rgba(16,185,129,0.9);color:#fff;font-size:0.78rem;font-weight:700;border:1px solid rgba(255,255,255,0.25);box-shadow:0 4px 12px rgba(0,0,0,0.25);">
                    <i class="fa-solid fa-calendar-check me-1.5"></i> Event Mendatang
                </span>
            @endif
        </div>

        <h1 class="fw-bold mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $event->judul }}</h1>
        <div class="d-flex flex-wrap gap-3 mt-3" style="opacity:0.85;font-size:0.95rem;">
            <span><i class="fa-regular fa-calendar me-1"></i> {{ $event->tanggal->translatedFormat('d F Y') }}</span>
            @if($event->jam)
            <span><i class="fa-regular fa-clock me-1"></i> {{ $event->jam }}</span>
            @endif
            <span><i class="fa-solid fa-location-dot me-1"></i> {{ $event->lokasi }}</span>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Alert Informasi jika Event Sudah Terlewat --}}
            @if ($isExpired)
                <div class="alert alert-secondary d-flex align-items-center gap-3 rounded-4 p-3 mb-4 border-0 shadow-sm" style="background:#f8f9fa;border-left:4px solid #dc3545 !important;">
                    <i class="fa-solid fa-clock-rotate-left fs-3 text-danger"></i>
                    <div>
                        <div class="fw-bold text-dark">Informasi: Agenda Event Ini Telah Selesai Diselenggarakan</div>
                        <div class="small text-muted">Acara ini telah terlaksana pada tanggal {{ $event->tanggal->translatedFormat('d F Y') }}. Halaman ini tetap dapat diakses sebagai arsip dokumentasi pariwisata Magetan.</div>
                    </div>
                </div>
            @endif

            @if($event->poster)
            <div class="mb-5 rounded-4 overflow-hidden shadow-sm text-center" style="border:1px solid var(--border);">
                <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->judul }}" style="display:block;margin:0 auto;width:auto;max-width:100%;height:auto;{{ $isExpired ? 'filter:saturate(0.9);' : '' }}">
            </div>
            @endif

            {{-- Info Box --}}
            <div class="card border-0 mb-5 p-4" style="background:var(--bg-light);border-radius:16px;border-left:4px solid var(--accent)!important;">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:42px;height:42px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-regular fa-calendar text-white"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Tanggal</div>
                                <div class="fw-bold" style="color:var(--primary);">{{ $event->tanggal->translatedFormat('d F Y') }}</div>
                            </div>
                        </div>
                    </div>
                    @if($event->jam)
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:42px;height:42px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-regular fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Waktu</div>
                                <div class="fw-bold" style="color:var(--primary);">{{ $event->jam }}</div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:42px;height:42px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-location-dot text-white"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Lokasi</div>
                                <div class="fw-bold" style="color:var(--primary);">{{ $event->lokasi }}</div>
                            </div>
                        </div>
                    </div>
                    @if($event->link_pendaftaran)
                    <div class="col-sm-6 d-flex align-items-center">
                        @if ($isExpired)
                            <button class="btn fw-semibold px-4 disabled" style="border-radius:10px;background:#6c757d;color:#fff;opacity:0.8;" disabled>
                                <i class="fa-solid fa-ban me-2"></i>Pendaftaran Ditutup
                            </button>
                        @else
                            <a href="{{ $event->link_pendaftaran }}" target="_blank" class="btn fw-bold px-4" style="border-radius:10px;background:var(--accent);color:#fff;">
                                <i class="fa-solid fa-arrow-right me-2"></i>Daftar Sekarang
                            </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="event-content" style="line-height:1.9;font-size:1.05rem;color:var(--text-dark);text-align:justify;">
                {!! nl2br(e($event->deskripsi)) !!}
            </div>

            <hr class="my-5">

            @php
                $backUrl = route('public.event');
                if (request()->has('page')) {
                    $backUrl = route('public.event', request()->query());
                } elseif (url()->previous() && url()->previous() !== url()->current() && str_contains(url()->previous(), '/event')) {
                    $backUrl = url()->previous();
                }
            @endphp
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ $backUrl }}" onclick="if(document.referrer && document.referrer.includes('/event')){ history.back(); return false; }" class="btn-interactive btn-interactive-forest btn-interactive-lg">
                    <span class="btn-text-initial">Kembali ke Daftar Event</span>
                    <div class="btn-text-hover">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali ke Daftar Event</span>
                    </div>
                    <div class="btn-bubble"></div>
                </a>

                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary rounded-pill px-3 btn-sm" onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan event berhasil disalin!');">
                        <i class="fa-regular fa-share-from-square me-1"></i> Bagikan
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
