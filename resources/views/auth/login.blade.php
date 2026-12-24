@extends('layouts.admin-app')

@section('content')

<style>
    :root {
        --aw-dark: #061B3D;      /* same navy as home.css */
        --aw-primary: #BFD7F5;   /* replace with --primary from style.css */
        --aw-secondary: #FFD54A; /* replace with --secondary from style.css */
        --aw-bg: #F5F7FB;        /* replace with --bg from style.css */
        --aw-line: rgba(6, 27, 61, .18);
    }
    body { background: var(--aw-bg); }
    .login-wrapper { min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .login-card { width: 100%; max-width: 950px; display: flex; background: #fff; border-radius: 28px; overflow: hidden; box-shadow: 0 16px 40px rgba(6, 27, 61, .12); }

    .login-left { position: relative; isolation: isolate; overflow: hidden; width: 45%; padding: 48px 28px; text-align: center; background: var(--aw-primary); color: var(--aw-dark); display: flex; flex-direction: column; align-items: center; justify-content: center; }
    .login-left::after { content: ""; position: absolute; z-index: -1; bottom: 0; left: 50%; transform: translateX(-50%); width: 78%; height: 55%; background: var(--aw-secondary); border-radius: 999px 999px 0 0; }
    .logo-box { background: #fff; padding: 14px 22px; border-radius: 16px; margin-bottom: 20px; }
    .logo-box img { width: 150px; max-height: 80px; object-fit: contain; }
    .login-left h2 { font-weight: 700; margin-bottom: 8px; }
    .login-left p { font-size: 14px; margin: 0; }

    .login-right { width: 55%; padding: 48px 40px; color: var(--aw-dark); }
    .login-title { font-weight: 700; margin-bottom: 26px; color: var(--aw-dark); }
    .form-control { border-radius: 12px; padding: 12px; background: var(--aw-bg); border: 1px solid var(--aw-line); }
    .form-control:focus { box-shadow: none; border-color: var(--aw-dark); background: #fff; }
    .form-check-label { font-size: 14px; }
    .form-check-input:checked { background-color: var(--aw-dark); border-color: var(--aw-dark); }
    .forgot-link { font-size: 14px; color: var(--aw-dark); }
    .btn-login { width: 100%; padding: 12px; border: 0; border-radius: 999px; background: var(--aw-dark); color: #fff; font-weight: 600; transition: .3s; }
    .btn-login:hover { background: var(--aw-secondary); color: var(--aw-dark); }

    @media (max-width: 768px) {
        .login-card { flex-direction: column; }
        .login-left, .login-right { width: 100%; }
        .login-right { padding: 32px 22px; }
    }
</style>

@php
    $siteName = $general?->site_name ?: 'Shyamo Digital';
    $logo = $general?->admin_login_logo
        ? asset('storage/' . $general->admin_login_logo)
        : asset('assets/images/logo.png');
@endphp

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-left">
            <div class="logo-box"><img src="{{ $logo }}" alt="{{ $siteName }}"></div>
            <h2>{{ $siteName }}</h2>
            <p>{{ $general?->tagline ?: 'Mobile Accessories & Mobile Covers' }}</p>
        </div>

        <div class="login-right">
            <h4 class="login-title">Admin Login</h4>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="form-control @error('email') is-invalid @enderror">
                    @error('email')<span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>@enderror
                </div>

                <div class="mb-3">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required
                        class="form-control @error('password') is-invalid @enderror">
                    @error('password')<span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>@enderror
                </div>

                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Remember Me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">Forgot Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-login">Login</button>
            </form>
        </div>
    </div>
</div>

@endsection