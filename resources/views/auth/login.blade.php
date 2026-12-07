@extends('layouts.master')

@section('title', 'Login')

@section('content')

<div class="login-page" id="loginPage">

    {{-- SPLIT CURTAIN OVERLAY (TETAP MENUTUP SAMPAI PINDAH DASHBOARD) --}}
    <div class="split-reveal-overlay" id="splitRevealOverlay" aria-hidden="true">
        <div class="split-panel split-panel-left"></div>
        <div class="split-panel split-panel-right"></div>
        <div class="split-center-badge" id="splitCenterBadge">
            <img src="{{ asset('images/logo/logo.jpeg') }}" alt="Logo Ranatavan Dimsum">
            <span>Membuka Dashboard...</span>
        </div>
    </div>

    {{-- BACKGROUND --}}
    <div class="login-decoration decoration-one"></div>
    <div class="login-decoration decoration-two"></div>

    <div class="container-fluid login-container">
        <div class="row justify-content-center align-items-center min-vh-100 py-4">

            <div class="col-12 col-xl-11 col-xxl-10">

                <div class="login-card" id="loginCard">
                    <div class="row g-0">

                        {{-- =====================================
                            BAGIAN KIRI
                        ====================================== --}}
                        <div class="col-lg-6">

                            <div class="login-left" id="loginLeft">

                                {{-- DEKORASI LENTERA --}}
                                <div class="lantern lantern-one">🏮</div>
                                <div class="lantern lantern-two">🏮</div>

                                {{-- LOGO BESAR ASLI --}}
                                <div class="main-logo-area">
                                    <div class="main-logo-circle">
                                        <img
                                            src="{{ asset('images/logo/logo.jpeg') }}"
                                            alt="Logo Ranatavan Dimsum"
                                        >
                                    </div>
                                </div>

                                {{-- TEKS BRAND --}}
                                <div class="brand-content">

                                    <h1>
                                        Delicious
                                        <span>Moments</span>
                                        Start Here.
                                    </h1>

                                    <div class="brand-underline"></div>

                                    <p>
                                        Sajian dimsum istimewa dengan cita rasa
                                        yang selalu menghadirkan kebahagiaan.
                                    </p>

                                    <div class="brand-features">
                                        <div>
                                            <i class="bi bi-check-circle-fill"></i>
                                            Fresh Ingredients
                                        </div>

                                        <div>
                                            <i class="bi bi-check-circle-fill"></i>
                                            Quality Taste
                                        </div>

                                        <div>
                                            <i class="bi bi-check-circle-fill"></i>
                                            Easy Management
                                        </div>
                                    </div>

                                </div>

                                {{-- FOTO DIMSUM --}}
                                <div class="food-gallery">

                                    <div class="food-image food-image-one">
                                        <img
                                            src="https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=900&q=85"
                                            alt="Dimsum kukus"
                                        >
                                    </div>

                                    <div class="food-image food-image-two">
                                        <img
                                            src="https://images.unsplash.com/photo-1541696432-82c6da8ce7bf?auto=format&fit=crop&w=900&q=85"
                                            alt="Hidangan dimsum"
                                        >
                                    </div>

                                    <div class="delicious-sticker">
                                        <strong>100%</strong>
                                        <span>DELICIOUS</span>
                                    </div>

                                </div>

                                {{-- BOTTOM --}}
                                <div class="brand-bottom">
                                    <span>🥟 FRESH</span>
                                    <i></i>
                                    <span>🥟 DELICIOUS</span>
                                    <i></i>
                                    <span>🥟 SPECIAL</span>
                                </div>

                                <div class="left-circle circle-one"></div>
                                <div class="left-circle circle-two"></div>

                            </div>

                        </div>

                        {{-- =====================================
                            BAGIAN KANAN (1 LOGIN SAJA)
                        ====================================== --}}
                        <div class="col-lg-6">

                            <div class="login-right">

                                {{-- DEKORASI --}}
                                <div class="form-decoration form-decoration-one"></div>
                                <div class="form-decoration form-decoration-two"></div>

                                <div class="login-content">

                                    {{-- LOGO KECIL ASLI --}}
                                    <div class="form-logo">
                                        <div class="form-logo-circle" id="formLogoCircle">
                                            <img
                                                src="{{ asset('images/logo/logo.jpeg') }}"
                                                alt="Logo Ranatavan Dimsum"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-heading">
                                        <h2>Login ke Akun Anda</h2>
                                        <p>
                                            Kelola bisnis dimsum dengan mudah
                                            dan efisien.
                                        </p>
                                    </div>

                                    {{-- ERROR LOGIN --}}
                                    @if ($errors->any())
                                        <div class="alert alert-danger login-alert" id="loginAlert">
                                            <div class="d-flex gap-2">
                                                <i class="bi bi-exclamation-circle-fill"></i>

                                                <div>
                                                    <strong>Login gagal!</strong>

                                                    @foreach ($errors->all() as $error)
                                                        <div>{{ $error }}</div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- FORM LOGIN --}}
                                    <form
                                        action="{{ route('login.process') }}"
                                        method="POST"
                                        class="login-form"
                                        id="loginForm"
                                    >

                                        @csrf

                                        {{-- EMAIL --}}
                                        <div class="input-group-custom">

                                            <div class="input-icon">
                                                <i class="bi bi-person-fill"></i>
                                            </div>

                                            <input
                                                type="email"
                                                id="email"
                                                name="email"
                                                placeholder="Alamat Email"
                                                value="{{ old('email') }}"
                                                autocomplete="username"
                                                required
                                                autofocus
                                            >

                                        </div>

                                        {{-- PASSWORD --}}
                                        <div class="input-group-custom">

                                            <div class="input-icon">
                                                <i class="bi bi-lock-fill"></i>
                                            </div>

                                            <input
                                                type="password"
                                                id="password"
                                                name="password"
                                                placeholder="Password"
                                                autocomplete="current-password"
                                                required
                                            >

                                            <button
                                                type="button"
                                                class="password-toggle"
                                                id="togglePassword"
                                                aria-label="Tampilkan password"
                                            >
                                                <i class="bi bi-eye-slash"></i>
                                            </button>

                                        </div>

                                        {{-- TOMBOL LOGIN --}}
                                        <button type="submit" class="btn-login" id="submitLoginBtn">
                                            <i class="bi bi-box-arrow-in-right" id="submitLoginIcon"></i>
                                            <span id="submitLoginLabel">Login</span>
                                            <span class="login-spinner" id="loginSpinner"></span>
                                        </button>

                                    </form>

                                    {{-- PEMISAH --}}
                                    <div class="login-separator">
                                        <span></span>
                                        <p>atau</p>
                                        <span></span>
                                    </div>

                                    {{-- KEMBALI KE BERANDA --}}
                                    <a href="{{ url('/') }}" class="btn-home">
                                        <i class="bi bi-house-fill"></i>
                                        Kembali ke Beranda
                                    </a>

                                    {{-- FOOTER --}}
                                    <div class="login-footer">
                                        <p>
                                            Ranatavan Dimsum
                                            <span>•</span>
                                            Good Food, Good Mood
                                            <i class="bi bi-heart-fill"></i>
                                        </p>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

<style>
    :root {
        --orange: #ff7900;
        --orange-dark: #e95d00;
        --brown: #54270f;
        --cream: #fff8ef;
        --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
        --ease-curtain: cubic-bezier(0.76, 0, 0.24, 1);
    }

    .login-page *,
    .login-page *::before,
    .login-page *::after {
        box-sizing: border-box;
    }

    .login-page {
        min-height: 100vh;
        position: relative;
        overflow: hidden;
        padding: 20px 0;
        background:
            radial-gradient(circle at 0% 0%, #ffdfb9, transparent 35%),
            radial-gradient(circle at 100% 100%, #ffd7a8, transparent 35%),
            #fff8ef;
        font-family: 'DM Sans', Arial, sans-serif;
    }

    .login-container {
        position: relative;
        z-index: 2;
    }

    /* SPLIT CURTAIN OVERLAY */
    .split-reveal-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        pointer-events: none;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.15s ease, visibility 0.15s ease;
    }

    .split-reveal-overlay.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: all;
    }

    .split-panel {
        position: absolute;
        top: 0;
        width: 50.5%;
        height: 100%;
        will-change: transform;
        transition: transform 0.36s var(--ease-curtain);
    }

    .split-panel-left {
        left: 0;
        background: linear-gradient(155deg, #ff8d1a 0%, #c84b00 65%, #54270f 100%);
        transform: translate3d(-102%, 0, 0);
    }

    .split-panel-right {
        right: 0;
        background: linear-gradient(205deg, #ff8d1a 0%, #c84b00 65%, #54270f 100%);
        transform: translate3d(102%, 0, 0);
    }

    /* Menutup rapat dan tetap menutup layar sampai navigasi selesai */
    .split-reveal-overlay.is-closing .split-panel-left,
    .split-reveal-overlay.is-closing .split-panel-right {
        transform: translate3d(0, 0, 0);
    }

    .split-center-badge {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate3d(-50%, -44%, 0) scale(0.92);
        z-index: 10000;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        opacity: 0;
        will-change: transform, opacity;
        transition: transform 0.32s var(--ease-smooth), opacity 0.25s ease;
        color: #fff8ef;
        font-weight: 800;
        font-size: 14px;
        letter-spacing: 0.5px;
        text-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
    }

    .split-center-badge img {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ffcf61;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.28);
        animation: dimsumLogoFloat 2.4s ease-in-out infinite !important;
    }

    .split-reveal-overlay.is-closing .split-center-badge {
        opacity: 1;
        transform: translate3d(-50%, -50%, 0) scale(1);
    }

    /* KEYFRAMES ANIMASI */
    @keyframes dimsumCardEnter {
        0% {
            opacity: 0;
            transform: translate3d(0, 24px, 0) scale(0.988);
        }
        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes dimsumFadeUp {
        0% {
            opacity: 0;
            transform: translate3d(0, 14px, 0);
        }
        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes dimsumLanternSwing {
        0%, 100% {
            transform: rotate(-6deg);
        }
        50% {
            transform: rotate(6deg);
        }
    }

    @keyframes dimsumLogoFloat {
        0%, 100% {
            transform: translate3d(0, 0, 0);
        }
        50% {
            transform: translate3d(0, -8px, 0);
        }
    }

    @keyframes dimsumStickerPulse {
        0%, 100% {
            transform: rotate(-12deg) scale(1);
        }
        50% {
            transform: rotate(-9deg) scale(1.04);
        }
    }

    @keyframes dimsumShake {
        0%, 100% { transform: translate3d(0, 0, 0); }
        20% { transform: translate3d(-6px, 0, 0); }
        40% { transform: translate3d(6px, 0, 0); }
        60% { transform: translate3d(-4px, 0, 0); }
        80% { transform: translate3d(4px, 0, 0); }
    }

    @keyframes dimsumSpin {
        to {
            transform: rotate(360deg);
        }
    }

    /* MAIN CARD */
    .login-card {
        overflow: hidden;
        border-radius: 27px;
        background: white;
        box-shadow: 0 25px 70px rgba(92, 44, 15, .18);
        will-change: transform, opacity;
        transition: transform 0.32s var(--ease-smooth), opacity 0.25s ease;
        animation: dimsumCardEnter 0.8s var(--ease-smooth) both !important;
    }

    .login-card.is-leaving {
        opacity: 0.35;
        transform: scale(0.975);
    }

    /* LEFT SECTION */
    .login-left {
        min-height: 750px;
        height: 100%;
        position: relative;
        overflow: hidden;
        padding: 30px 38px 25px;
        display: flex;
        flex-direction: column;
        background:
            linear-gradient(
                145deg,
                rgba(255, 160, 70, .93),
                rgba(226, 91, 0, .94)
            ),
            url('https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1200&q=85') center/cover;
        color: white;
    }

    .lantern {
        position: absolute;
        z-index: 1;
        font-size: 48px;
        opacity: .92;
        transform-origin: top center;
        will-change: transform;
        filter: drop-shadow(0 7px 12px rgba(80, 30, 0, .2));
        animation: dimsumLanternSwing 4s ease-in-out infinite !important;
    }

    .lantern-one {
        top: 5px;
        left: 8px;
    }

    .lantern-two {
        top: 15px;
        right: 8px;
        font-size: 38px;
        animation-delay: 1.3s !important;
    }

    /* LOGO UTAMA */
    .main-logo-area {
        position: relative;
        z-index: 3;
        display: flex;
        justify-content: center;
        margin-top: 12px;
    }

    .main-logo-circle {
        width: 245px;
        height: 245px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        background: transparent;
        box-shadow: 0 12px 30px rgba(76, 30, 5, .18);
        will-change: transform;
        animation: dimsumLogoFloat 4.6s ease-in-out infinite !important;
        transition: transform 0.4s var(--ease-smooth);
    }

    .main-logo-circle:hover {
        transform: scale(1.04);
    }

    .main-logo-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        mix-blend-mode: multiply;
        display: block;
    }

    /* BRAND TEXT */
    .brand-content {
        position: relative;
        z-index: 3;
        text-align: left;
        margin-top: 22px;
        animation: dimsumFadeUp 0.85s var(--ease-smooth) 0.12s both !important;
    }

    .brand-content h1 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(34px, 4vw, 48px);
        font-weight: 900;
        line-height: 1.08;
        color: white;
        margin: 0;
        text-shadow: 0 3px 12px rgba(80, 30, 0, .16);
    }

    .brand-content h1 span {
        display: block;
        color: #71320e;
    }

    .brand-underline {
        width: 135px;
        height: 5px;
        border-radius: 20px;
        background: #ffcc66;
        margin: 15px 0;
        transition: width 0.4s var(--ease-smooth);
    }

    .login-left:hover .brand-underline {
        width: 180px;
    }

    .brand-content p {
        color: #fff4e7;
        font-size: 12px;
        line-height: 1.8;
        max-width: 370px;
    }

    .brand-features {
        display: flex;
        flex-wrap: wrap;
        gap: 9px 15px;
        margin-top: 15px;
    }

    .brand-features div {
        font-size: 10px;
        font-weight: 700;
        color: white;
        transition: transform 0.3s var(--ease-smooth);
    }

    .brand-features div:hover {
        transform: translateY(-2px);
    }

    .brand-features i {
        color: #ffdf9a;
        margin-right: 4px;
    }

    /* FOOD GALLERY */
    .food-gallery {
        height: 220px;
        position: relative;
        z-index: 3;
        margin-top: 25px;
        animation: dimsumFadeUp 0.9s var(--ease-smooth) 0.2s both !important;
    }

    .food-image {
        position: absolute;
        overflow: hidden;
        border: 5px solid rgba(255,255,255,.65);
        border-radius: 22px;
        box-shadow: 0 12px 30px rgba(75, 30, 5, .24);
        transition: transform 0.4s var(--ease-smooth);
    }

    .food-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform 0.5s var(--ease-smooth);
    }

    .food-image:hover img {
        transform: scale(1.06);
    }

    .food-image-one {
        width: 62%;
        height: 195px;
        left: 0;
        bottom: 0;
        transform: rotate(-3deg);
    }

    .food-image-one:hover {
        transform: rotate(-1deg) translateY(-4px);
    }

    .food-image-two {
        width: 52%;
        height: 165px;
        right: 0;
        top: 0;
        transform: rotate(3deg);
    }

    .food-image-two:hover {
        transform: rotate(1deg) translateY(-4px);
    }

    .delicious-sticker {
        position: absolute;
        z-index: 4;
        left: 4%;
        bottom: 5px;
        width: 95px;
        height: 95px;
        border-radius: 50%;
        background: #c92c16;
        border: 4px solid #ffcf61;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        transform: rotate(-12deg);
        box-shadow: 0 6px 15px rgba(80, 20, 0, .2);
        animation: dimsumStickerPulse 3.4s ease-in-out infinite !important;
    }

    .delicious-sticker strong {
        font-size: 23px;
        font-weight: 900;
    }

    .delicious-sticker span {
        font-size: 9px;
        font-weight: 900;
    }

    /* BOTTOM BRAND */
    .brand-bottom {
        position: relative;
        z-index: 3;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: auto;
        padding-top: 20px;
        color: white;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .7px;
    }

    .brand-bottom i {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #ffdf9a;
    }

    .left-circle {
        position: absolute;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        pointer-events: none;
    }

    .circle-one {
        width: 300px;
        height: 300px;
        right: -150px;
        top: 120px;
    }

    .circle-two {
        width: 200px;
        height: 200px;
        right: -100px;
        top: 170px;
    }

    /* RIGHT SECTION */
    .login-right {
        min-height: 750px;
        height: 100%;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 45px;
        background:
            radial-gradient(circle at 100% 0%, #ffe5cb, transparent 35%),
            radial-gradient(circle at 0% 100%, #fff0df, transparent 30%),
            #fffdf9;
    }

    .login-content {
        width: 100%;
        max-width: 470px;
        position: relative;
        z-index: 2;
        animation: dimsumFadeUp 0.85s var(--ease-smooth) 0.15s both !important;
    }

    .form-decoration {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .form-decoration-one {
        width: 180px;
        height: 180px;
        background: rgba(255, 135, 28, .12);
        right: -80px;
        top: -65px;
    }

    .form-decoration-two {
        width: 130px;
        height: 130px;
        border: 15px solid rgba(255, 135, 28, .08);
        left: -70px;
        bottom: 30px;
    }

    /* LOGO KECIL */
    .form-logo {
        display: flex;
        justify-content: center;
        margin-bottom: 22px;
    }

    .form-logo-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        background: transparent;
        box-shadow: 0 5px 18px rgba(100, 50, 15, .12);
        transition: transform 0.4s var(--ease-smooth);
    }

    .form-logo-circle:hover {
        transform: scale(1.05) rotate(3deg);
    }

    .form-logo-circle img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        border-radius: 50%;
        mix-blend-mode: multiply;
    }

    /* FORM HEADING */
    .form-heading {
        text-align: center;
        margin-bottom: 27px;
    }

    .form-heading h2 {
        color: #51260f;
        font-size: 30px;
        font-weight: 900;
        margin: 0 0 10px;
    }

    .form-heading p {
        color: #8e7568;
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    /* ERROR */
    .login-alert {
        font-size: 12px;
        border-radius: 12px;
        margin-bottom: 20px;
        animation: dimsumShake 0.45s var(--ease-smooth) !important;
    }

    /* INPUT */
    .login-form {
        width: 100%;
    }

    .input-group-custom {
        width: 100%;
        height: 64px;
        display: flex;
        align-items: center;
        border: 1.5px solid #ddcfc4;
        border-radius: 17px;
        background: rgba(255,255,255,.85);
        margin-bottom: 20px;
        overflow: hidden;
        transition: border-color 0.28s var(--ease-smooth), box-shadow 0.28s var(--ease-smooth), transform 0.28s var(--ease-smooth), background 0.28s var(--ease-smooth);
    }

    .input-group-custom:focus-within {
        border-color: #f47b16;
        box-shadow: 0 0 0 4px rgba(244, 123, 22, .14);
        background: white;
        transform: translateY(-2px);
    }

    .input-icon {
        width: 68px;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #92796b;
        font-size: 23px;
        flex-shrink: 0;
        transition: color 0.28s var(--ease-smooth), transform 0.28s var(--ease-smooth);
    }

    .input-group-custom:focus-within .input-icon {
        color: #f47b16;
        transform: scale(1.06);
    }

    .input-group-custom input {
        width: 100%;
        height: 100%;
        border: none;
        outline: none;
        background: transparent;
        color: #54301e;
        font-size: 15px;
        padding: 0 8px;
        box-shadow: none;
    }

    .input-group-custom input::placeholder {
        color: #917c70;
    }

    .password-toggle {
        width: 55px;
        height: 100%;
        flex-shrink: 0;
        border: none;
        background: transparent;
        color: #92796b;
        font-size: 21px;
        cursor: pointer;
        transition: color 0.22s ease, transform 0.22s var(--ease-smooth);
    }

    .password-toggle:hover {
        color: #ed6b10;
        transform: scale(1.06);
    }

    /* LOGIN BUTTON */
    .btn-login {
        width: 100%;
        height: 64px;
        border: none;
        border-radius: 17px;
        background: linear-gradient(110deg, #ff8a00, #ff6900);
        color: white;
        font-size: 19px;
        font-weight: 900;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 13px;
        margin-top: 25px;
        cursor: pointer;
        box-shadow: 0 9px 20px rgba(238, 105, 0, .24);
        transition: transform 0.32s var(--ease-smooth), box-shadow 0.32s var(--ease-smooth), background 0.28s ease;
    }

    .btn-login:hover {
        color: white;
        transform: translateY(-3px);
        background: linear-gradient(110deg, #f77900, #e95100);
        box-shadow: 0 13px 25px rgba(238, 105, 0, .32);
    }

    .btn-login:active {
        transform: translateY(0) scale(0.985);
    }

    .login-spinner {
        display: none;
        width: 22px;
        height: 22px;
        border: 3px solid rgba(255, 255, 255, 0.35);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: dimsumSpin 0.75s linear infinite !important;
    }

    /* SEPARATOR */
    .login-separator {
        display: flex;
        align-items: center;
        gap: 20px;
        margin: 25px 0;
    }

    .login-separator span {
        height: 1px;
        flex: 1;
        background: #dfd1c7;
    }

    .login-separator p {
        margin: 0;
        color: #92796b;
        font-size: 14px;
    }

    /* HOME BUTTON */
    .btn-home {
        width: 100%;
        min-height: 57px;
        border: 1.5px solid #ff7900;
        border-radius: 17px;
        color: #642c10;
        background: rgba(255,255,255,.8);
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 800;
        transition: background 0.28s var(--ease-smooth), color 0.28s var(--ease-smooth), transform 0.28s var(--ease-smooth);
    }

    .btn-home:hover {
        background: #fff0e3;
        color: #e65e00;
        transform: translateY(-2px);
    }

    .btn-home i {
        font-size: 19px;
    }

    /* FOOTER */
    .login-footer {
        text-align: center;
        margin-top: 32px;
    }

    .login-footer p {
        color: #713c25;
        font-size: 13px;
        margin: 0;
    }

    .login-footer span {
        margin: 0 5px;
        color: #e67b30;
    }

    .login-footer i {
        color: #ed4037;
        margin-left: 4px;
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
        .login-left {
            min-height: 700px;
        }
        .login-right {
            min-height: 650px;
        }
    }

    @media (max-width: 575px) {
        .login-page {
            padding: 10px;
        }
        .login-card {
            border-radius: 20px;
        }
        .login-left {
            min-height: auto;
            padding: 25px 22px;
        }
        .main-logo-circle {
            width: 180px;
            height: 180px;
        }
        .brand-content {
            margin-top: 25px;
        }
        .brand-content h1 {
            font-size: 35px;
        }
        .food-gallery {
            height: 180px;
        }
        .food-image-one {
            height: 160px;
        }
        .food-image-two {
            height: 135px;
        }
        .delicious-sticker {
            width: 75px;
            height: 75px;
        }
        .delicious-sticker strong {
            font-size: 19px;
        }
        .login-right {
            min-height: auto;
            padding: 40px 23px;
        }
        .form-logo-circle {
            width: 85px;
            height: 85px;
        }
        .form-heading h2 {
            font-size: 25px;
        }
        .form-heading p {
            font-size: 12px;
        }
        .input-group-custom {
            height: 57px;
        }
        .btn-login {
            height: 57px;
        }
    }
</style>

<script>
(function () {
    function initLoginPage() {
        var passwordInput = document.getElementById('password');
        var toggleButton = document.getElementById('togglePassword');

        if (passwordInput && toggleButton && !toggleButton.dataset.bound) {
            toggleButton.dataset.bound = '1';
            toggleButton.addEventListener('click', function () {
                var isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';

                toggleButton.innerHTML = isPassword
                    ? '<i class="bi bi-eye"></i>'
                    : '<i class="bi bi-eye-slash"></i>';

                toggleButton.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        }

        var loginForm = document.getElementById('loginForm');
        var loginCard = document.getElementById('loginCard');
        var submitBtn = document.getElementById('submitLoginBtn');
        var submitIcon = document.getElementById('submitLoginIcon');
        var submitLabel = document.getElementById('submitLoginLabel');
        var spinner = document.getElementById('loginSpinner');
        var splitOverlay = document.getElementById('splitRevealOverlay');

        if (loginForm && !loginForm.dataset.bound) {
            loginForm.dataset.bound = '1';
            loginForm.addEventListener('submit', function (e) {
                if (!loginForm.checkValidity()) return;

                if (loginForm.dataset.submitting === '1') return;
                e.preventDefault();
                loginForm.dataset.submitting = '1';

                if (submitLabel) submitLabel.textContent = 'Memproses...';
                if (submitIcon) submitIcon.style.display = 'none';
                if (spinner) spinner.style.display = 'inline-block';
                if (submitBtn) submitBtn.style.pointerEvents = 'none';
                if (loginCard) loginCard.classList.add('is-leaving');

                if (splitOverlay) {
                    splitOverlay.classList.add('is-active');

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            splitOverlay.classList.add('is-closing');
                        });
                    });

                    // Submit setelah tirai menutup rapat (tirai tetap menutupi sampai dashboard tampil)
                    setTimeout(function () {
                        loginForm.submit();
                    }, 360);
                } else {
                    loginForm.submit();
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLoginPage);
    } else {
        initLoginPage();
    }
})();
</script>

@endsection