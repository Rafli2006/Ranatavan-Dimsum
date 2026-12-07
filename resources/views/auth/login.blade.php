@extends('layouts.master')

@section('title', 'Login')

@section('content')

<div class="login-page" id="loginPage" style="transition: background 0.5s ease;">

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
                                <div class="lantern lantern-one" id="lanternOne">🏮</div>
                                <div class="lantern lantern-two" id="lanternTwo">🏮</div>

                                {{-- LOGO BESAR ASLI --}}
                                <div class="main-logo-area">
                                    <div class="main-logo-circle" id="mainLogoCircle">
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

                                    <div class="delicious-sticker" id="deliciousSticker">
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
                            BAGIAN KANAN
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

                                    {{-- SWITCHER: LOGIN / LOGIN ADMIN / LOGIN KASIR --}}
                                    <div class="role-switcher-box" id="roleSwitcherBox">
                                        <span class="role-slider" id="roleSlider"></span>
                                        <button type="button" class="role-btn is-active" data-role="user">
                                            <i class="bi bi-person-check-fill"></i> Login
                                        </button>
                                        <button type="button" class="role-btn" data-role="admin">
                                            <i class="bi bi-shield-lock-fill"></i> Login Admin
                                        </button>
                                        <button type="button" class="role-btn" data-role="kasir">
                                            <i class="bi bi-cart-check-fill"></i> Login Kasir
                                        </button>
                                    </div>

                                    {{-- AREA KONTEN FORM YANG BERANIMASI --}}
                                    <div class="form-anim-box" id="formAnimBox">

                                        <div class="form-heading">
                                            <span class="role-badge-text" id="roleBadgeText">AKSES AKUN</span>
                                            <h2 id="formHeadingTitle">Login ke Akun Anda</h2>
                                            <p id="formHeadingDesc">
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
                                            <input type="hidden" name="login_as" id="loginAsInput" value="user">

                                            {{-- EMAIL --}}
                                            <div class="input-group-custom">

                                                <div class="input-icon">
                                                    <i class="bi bi-person-fill" id="emailInputIcon"></i>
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

                                    </div>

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
        --theme-main: #ff7900;
        --theme-soft: rgba(255, 121, 0, 0.14);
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

    /* KEYFRAMES ANIMASI */
    @keyframes dimsumCardIn {
        0% {
            opacity: 0;
            transform: translateY(30px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes dimsumLanternSwing {
        0%, 100% {
            transform: rotate(-7deg);
        }
        50% {
            transform: rotate(7deg);
        }
    }

    @keyframes dimsumLogoFloat {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes dimsumStickerBounce {
        0%, 100% {
            transform: rotate(-12deg) scale(1);
        }
        50% {
            transform: rotate(-8deg) scale(1.06);
        }
    }

    @keyframes dimsumSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes dimsumShake {
        0%, 100% { transform: translateX(0); }
        20% { transform: translateX(-7px); }
        40% { transform: translateX(7px); }
        60% { transform: translateX(-5px); }
        80% { transform: translateX(5px); }
    }

    /* MAIN CARD */
    .login-card {
        overflow: hidden;
        border-radius: 27px;
        background: white;
        box-shadow: 0 25px 70px rgba(92, 44, 15, .18);
        animation: dimsumCardIn 0.75s cubic-bezier(0.22, 1, 0.36, 1) both !important;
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
        transition: background 0.5s ease;
    }

    .lantern {
        position: absolute;
        z-index: 1;
        font-size: 48px;
        opacity: .92;
        transform-origin: top center;
        filter: drop-shadow(0 7px 12px rgba(80, 30, 0, .2));
        animation: dimsumLanternSwing 3.5s ease-in-out infinite !important;
    }

    .lantern-one {
        top: 5px;
        left: 8px;
    }

    .lantern-two {
        top: 15px;
        right: 8px;
        font-size: 38px;
        animation-delay: 1.2s !important;
    }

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
        animation: dimsumLogoFloat 4.2s ease-in-out infinite !important;
        transition: transform 0.35s ease;
    }

    .main-logo-circle:hover {
        transform: scale(1.05);
    }

    .main-logo-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        mix-blend-mode: multiply;
        display: block;
    }

    .brand-content {
        position: relative;
        z-index: 3;
        text-align: left;
        margin-top: 22px;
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
        transition: width 0.35s ease;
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
        transition: transform 0.25s ease;
    }

    .brand-features div:hover {
        transform: translateY(-2px);
    }

    .brand-features i {
        color: #ffdf9a;
        margin-right: 4px;
    }

    .food-gallery {
        height: 220px;
        position: relative;
        z-index: 3;
        margin-top: 25px;
    }

    .food-image {
        position: absolute;
        overflow: hidden;
        border: 5px solid rgba(255,255,255,.65);
        border-radius: 22px;
        box-shadow: 0 12px 30px rgba(75, 30, 5, .24);
        transition: transform 0.35s ease;
    }

    .food-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform 0.45s ease;
    }

    .food-image:hover img {
        transform: scale(1.07);
    }

    .food-image-one {
        width: 62%;
        height: 195px;
        left: 0;
        bottom: 0;
        transform: rotate(-3deg);
    }

    .food-image-two {
        width: 52%;
        height: 165px;
        right: 0;
        top: 0;
        transform: rotate(3deg);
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
        animation: dimsumStickerBounce 3s ease-in-out infinite !important;
    }

    .delicious-sticker strong {
        font-size: 23px;
        font-weight: 900;
    }

    .delicious-sticker span {
        font-size: 9px;
        font-weight: 900;
    }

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

    .form-logo {
        display: flex;
        justify-content: center;
        margin-bottom: 16px;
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
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .form-logo-circle img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        border-radius: 50%;
        mix-blend-mode: multiply;
    }

    /* ROLE SWITCHER */
    .role-switcher-box {
        position: relative;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        background: #f4eae1;
        border: 1px solid #e4d4c5;
        border-radius: 16px;
        padding: 4px;
        margin-bottom: 22px;
    }

    .role-slider {
        position: absolute;
        top: 4px;
        left: 4px;
        width: calc((100% - 8px) / 3);
        height: calc(100% - 8px);
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(84, 39, 15, 0.14);
        transition: transform 0.35s cubic-bezier(0.34, 1.45, 0.64, 1);
        z-index: 1;
    }

    .role-btn {
        position: relative;
        z-index: 2;
        border: none;
        background: transparent;
        padding: 9px 6px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 800;
        color: #876f61;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        transition: color 0.25s ease, transform 0.2s ease;
    }

    .role-btn:active {
        transform: scale(0.96);
    }

    .role-btn.is-active {
        color: var(--theme-main);
    }

    .form-anim-box {
        transition: opacity 0.25s ease, transform 0.3s ease;
    }

    .role-badge-text {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.6px;
        padding: 4px 12px;
        border-radius: 999px;
        background: var(--theme-soft);
        color: var(--theme-main);
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }

    .form-heading {
        text-align: center;
        margin-bottom: 24px;
    }

    .form-heading h2 {
        color: #51260f;
        font-size: 30px;
        font-weight: 900;
        margin: 0 0 8px;
    }

    .form-heading p {
        color: #8e7568;
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .login-alert {
        font-size: 12px;
        border-radius: 12px;
        margin-bottom: 20px;
        animation: dimsumShake 0.45s ease !important;
    }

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
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
    }

    .input-group-custom:focus-within {
        border-color: var(--theme-main);
        box-shadow: 0 0 0 4px var(--theme-soft);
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
        transition: color 0.25s ease;
    }

    .input-group-custom:focus-within .input-icon {
        color: var(--theme-main);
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
    }

    .password-toggle:hover {
        color: var(--theme-main);
    }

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
        margin-top: 22px;
        cursor: pointer;
        box-shadow: 0 9px 20px rgba(238, 105, 0, .24);
        transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.35s ease;
    }

    .btn-login:hover {
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 13px 25px rgba(84, 39, 15, .25);
    }

    .btn-login:active {
        transform: scale(0.98);
    }

    .login-spinner {
        display: none;
        width: 22px;
        height: 22px;
        border: 3px solid rgba(255,255,255,0.35);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: dimsumSpin 0.75s linear infinite !important;
    }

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

    .btn-home {
        width: 100%;
        min-height: 57px;
        border: 1.5px solid var(--theme-main);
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
        transition: .25s ease;
    }

    .btn-home:hover {
        background: #fff0e3;
        color: #e65e00;
        transform: translateY(-2px);
    }

    .btn-home i {
        font-size: 19px;
    }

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

    @media (max-width: 991px) {
        .login-left { min-height: 700px; }
        .login-right { min-height: 650px; }
    }

    @media (max-width: 575px) {
        .login-page { padding: 10px; }
        .login-card { border-radius: 20px; }
        .login-left { min-height: auto; padding: 25px 22px; }
        .main-logo-circle { width: 180px; height: 180px; }
        .brand-content { margin-top: 25px; }
        .brand-content h1 { font-size: 35px; }
        .food-gallery { height: 180px; }
        .food-image-one { height: 160px; }
        .food-image-two { height: 135px; }
        .delicious-sticker { width: 75px; height: 75px; }
        .delicious-sticker strong { font-size: 19px; }
        .login-right { min-height: auto; padding: 40px 23px; }
        .form-logo-circle { width: 85px; height: 85px; }
        .role-btn { font-size: 11px; padding: 8px 4px; }
        .form-heading h2 { font-size: 25px; }
        .form-heading p { font-size: 12px; }
        .input-group-custom { height: 57px; }
        .btn-login { height: 57px; font-size: 17px; }
    }
</style>

<script>
(function () {
    function initDimsumLoginAnimations() {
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

        var roleData = {
            user: {
                index: 0,
                badge: 'AKSES AKUN',
                title: 'Login ke Akun Anda',
                desc: 'Kelola bisnis dimsum dengan mudah dan efisien.',
                placeholder: 'Alamat Email',
                icon: 'bi-person-fill',
                btnLabel: 'Login',
                mainColor: '#ff7900',
                softColor: 'rgba(255, 121, 0, 0.14)',
                leftBg: "linear-gradient(145deg, rgba(255, 160, 70, .93), rgba(226, 91, 0, .94)), url('https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1200&q=85') center/cover",
                btnBg: 'linear-gradient(110deg, #ff8a00, #ff6900)'
            },
            admin: {
                index: 1,
                badge: 'PORTAL ADMINISTRATOR',
                title: 'Login Admin',
                desc: 'Kelola menu, stok bahan, pegawai, dan laporan penjualan.',
                placeholder: 'Email Administrator',
                icon: 'bi-shield-lock-fill',
                btnLabel: 'Login Admin',
                mainColor: '#d6362c',
                softColor: 'rgba(214, 54, 44, 0.15)',
                leftBg: "linear-gradient(145deg, rgba(235, 94, 52, .94), rgba(155, 34, 24, .95)), url('https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1200&q=85') center/cover",
                btnBg: 'linear-gradient(110deg, #e04338, #a82017)'
            },
            kasir: {
                index: 2,
                badge: 'PORTAL KASIR (POS)',
                title: 'Login Kasir',
                desc: 'Masuk untuk melayani transaksi pesanan dimsum pelanggan.',
                placeholder: 'Email Kasir',
                icon: 'bi-cart-check-fill',
                btnLabel: 'Login Kasir',
                mainColor: '#1f8a5b',
                softColor: 'rgba(31, 138, 91, 0.15)',
                leftBg: "linear-gradient(145deg, rgba(56, 161, 105, .93), rgba(23, 107, 67, .95)), url('https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1200&q=85') center/cover",
                btnBg: 'linear-gradient(110deg, #289c68, #166541)'
            }
        };

        var loginPage = document.getElementById('loginPage');
        var loginLeft = document.getElementById('loginLeft');
        var roleSlider = document.getElementById('roleSlider');
        var roleBtns = document.querySelectorAll('.role-btn');
        var formAnimBox = document.getElementById('formAnimBox');
        var formLogoCircle = document.getElementById('formLogoCircle');
        var loginAsInput = document.getElementById('loginAsInput');

        var roleBadgeText = document.getElementById('roleBadgeText');
        var formHeadingTitle = document.getElementById('formHeadingTitle');
        var formHeadingDesc = document.getElementById('formHeadingDesc');
        var emailInput = document.getElementById('email');
        var emailInputIcon = document.getElementById('emailInputIcon');
        var submitLoginBtn = document.getElementById('submitLoginBtn');
        var submitLoginLabel = document.getElementById('submitLoginLabel');
        var submitLoginIcon = document.getElementById('submitLoginIcon');
        var loginSpinner = document.getElementById('loginSpinner');
        var loginForm = document.getElementById('loginForm');

        function setRoleMode(key, animate) {
            var data = roleData[key] || roleData.user;

            if (roleSlider) {
                roleSlider.style.transform = 'translateX(' + (data.index * 100) + '%)';
            }

            roleBtns.forEach(function (btn) {
                if (btn.getAttribute('data-role') === key) {
                    btn.classList.add('is-active');
                } else {
                    btn.classList.remove('is-active');
                }
            });

            if (loginPage) {
                loginPage.style.setProperty('--theme-main', data.mainColor);
                loginPage.style.setProperty('--theme-soft', data.softColor);
            }

            if (loginLeft) {
                loginLeft.style.background = data.leftBg;
            }

            if (submitLoginBtn) {
                submitLoginBtn.style.background = data.btnBg;
            }

            if (loginAsInput) {
                loginAsInput.value = key;
            }

            var applyText = function () {
                if (roleBadgeText) roleBadgeText.textContent = data.badge;
                if (formHeadingTitle) formHeadingTitle.textContent = data.title;
                if (formHeadingDesc) formHeadingDesc.textContent = data.desc;
                if (emailInput) emailInput.placeholder = data.placeholder;
                if (submitLoginLabel) submitLoginLabel.textContent = data.btnLabel;
                if (emailInputIcon) emailInputIcon.className = 'bi ' + data.icon;
            };

            if (!animate || !formAnimBox) {
                applyText();
                return;
            }

            formAnimBox.style.opacity = '0';
            formAnimBox.style.transform = 'translateY(10px)';
            if (formLogoCircle) {
                formLogoCircle.style.transform = 'scale(0.85) rotate(-15deg)';
            }

            setTimeout(function () {
                applyText();
                formAnimBox.style.opacity = '1';
                formAnimBox.style.transform = 'translateY(0)';
                if (formLogoCircle) {
                    formLogoCircle.style.transform = 'scale(1) rotate(0deg)';
                }
            }, 180);
        }

        roleBtns.forEach(function (btn) {
            if (!btn.dataset.bound) {
                btn.dataset.bound = '1';
                btn.addEventListener('click', function () {
                    var targetRole = this.getAttribute('data-role');
                    setRoleMode(targetRole, true);
                });
            }
        });

        setRoleMode('user', false);

        if (loginForm && !loginForm.dataset.bound) {
            loginForm.dataset.bound = '1';
            loginForm.addEventListener('submit', function () {
                if (submitLoginLabel) submitLoginLabel.textContent = 'Memproses...';
                if (submitLoginIcon) submitLoginIcon.style.display = 'none';
                if (loginSpinner) loginSpinner.style.display = 'inline-block';
                if (submitLoginBtn) submitLoginBtn.style.pointerEvents = 'none';
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDimsumLoginAnimations);
    } else {
        initDimsumLoginAnimations();
    }
})();
</script>

@endsection