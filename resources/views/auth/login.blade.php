@extends('layouts.auth')

@section('title', 'Login | KONAN BPS')

@section('content')

<style>
    .toggle-password-img {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        width: 20px;
        height: 20px;
        z-index: 10;
        opacity: 0; /* default hidden */
        transition: opacity 0.2s;
        pointer-events: none; /* tidak bisa diklik saat hidden */
    }

    .toggle-password-img.show {
        opacity: 0.7;
        pointer-events: auto;
    }

    .toggle-password-img.show:hover {
        opacity: 1;
    }

    /* Hilangkan icon bawaan browser */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
        display: none;
    }

    input[type="password"]::-webkit-credentials-auto-fill-button {
        visibility: hidden;
        display: none !important;
        pointer-events: none;
    }
</style>

<div class="login-card">

    <div class="logo-bps">
        <img src="{{ asset('images/logo/logo-bps.png') }}" alt="Logo BPS" style="width: 50px; margin-bottom: 15px;">
    </div>

    <h1>Log in ke akun Anda</h1>
    <p class="subtitle">Masukkan Username atau NIP dan password di bawah ini</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Username atau NIP</label>
        
        <input type="text" 
               name="login" 
               placeholder="Masukkan NIP atau Username"
               value="{{ old('login') }}" 
               required autofocus
               style="@error('login') border-color: #dc2626; background-color: #fef2f2; @enderror">
        
        @error('login')
            <div style="color: #dc2626; font-size: 0.85rem; margin-top: -10px; margin-bottom: 15px; text-align: left;">
                {{ $message }}
            </div>
        @enderror

        <div class="password-row" style="margin-bottom: 5px;">
            <label style="margin-bottom: 0;">Password</label>
        </div>

        <div class="password-input-wrapper" style="position: relative;">
            <input type="password" 
                   name="password" 
                   id="passwordInput"
                   placeholder="Masukkan password Anda"
                   required
                   style="@error('password') border-color: #dc2626; background-color: #fef2f2; @enderror padding-right: 45px;">

            <img src="{{ asset('images/icons/eye-off.png') }}" 
                 id="eyeIcon" 
                 class="toggle-password-img"
                 alt="Show Password"
                 data-eye-open="{{ asset('images/icons/eye.png') }}"
                 data-eye-closed="{{ asset('images/icons/eye-off.png') }}"
                 onclick="togglePasswordImage()">
        </div>

        @error('password')
            <div style="color: #dc2626; font-size: 0.85rem; margin-top: -10px; margin-bottom: 15px; text-align: left;">
                {{ $message }}
            </div>
        @enderror

        <button type="submit" class="btn-login" style="margin-top: 20px;">Log in</button>
    </form>

</div>

<script src="{{ asset('js/auth.js') }}"></script>

<script>
    const passwordInput = document.getElementById('passwordInput');
    const eyeIcon = document.getElementById('eyeIcon');

    function toggleEyeVisibility() {
        if (passwordInput.value.length > 0) {
            eyeIcon.classList.add('show');
        } else {
            eyeIcon.classList.remove('show');
        }
    }

    // Trigger saat user mengetik
    passwordInput.addEventListener('input', toggleEyeVisibility);

    // Trigger saat halaman load (kalau ada autofill)
    window.addEventListener('load', toggleEyeVisibility);
</script>

@endsection