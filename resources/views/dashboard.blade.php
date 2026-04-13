@extends('layouts.main')

@section('title', 'Konan BPS')

@section('content')

    <div class="welcome-banner">
        <div>
            <h2 style="margin:0; font-weight:700;">Halo, {{ Auth::user()->name }}!</h2>
            <p style="margin-top:5px; opacity:0.8;">Selamat datang di Sistem KONAN BPS Kota Sukabumi.</p>
        </div>
    </div>

    {{-- ========================================== --}}
    {{--            TOMBOL KHUSUS ADMIN             --}}
    {{-- ========================================== --}}
    
    @if(Auth::user()->role == 'admin')
        
        <h4 style="margin-bottom: 20px; color: #475569; font-weight: 600;">Ringkasan Data</h4>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
            
            {{-- Total User --}}
            <a href="{{ route('kelola-pengguna.index') }}" class="stat-card">
                <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalUser }}</h3> 
                    <p>Total Pengguna</p>
                </div>
            </a>

            {{-- Total Template --}}
            <a href="{{ route('templates.index') }}" class="stat-card">
                <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="bi bi-file-earmark-code"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalTemplate }}</h3>
                    <p>Total Template</p>
                </div>
            </a>

        </div>

    @else

    {{-- ========================================== --}}
    {{--            TOMBOL KHUSUS USER              --}}
    {{-- ========================================== --}}

        <h4 style="margin-bottom: 20px; color: #475569; font-weight: 600;">Menu Cepat</h4>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px;">
            
            <a href="#" class="action-card">
                <div class="action-icon" style="color: #f59e0b;">
                    <i class="bi bi-cart-plus"></i>
                </div>
                <div class="action-title">Surat Pesanan</div>
                <div class="action-desc">Buat surat pesanan</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon" style="color: #3b82f6;">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="action-title">Surat Kontrak</div>
                <div class="action-desc">Buat surat kontrak</div>
            </a>

        </div>

    @endif

@endsection