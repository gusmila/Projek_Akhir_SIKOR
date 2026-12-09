@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <section class="card">
        <h1>Masuk ke SIKOR</h1>
        <p class="muted">Gunakan akun pengurus organisasi Anda.</p>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <div style="position:relative">
                    <input id="password" name="password" type="password" autocomplete="current-password" required style="padding-right:44px">
                    <button type="button" id="toggle-password" aria-label="Tampilkan kata sandi" aria-pressed="false" style="position:absolute;top:50%;right:8px;transform:translateY(-50%);display:inline-flex;border:0;border-radius:6px;background:transparent;padding:6px;color:#64748b;cursor:pointer;line-height:0">
                        <svg id="password-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/>
                            <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                        <svg id="password-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none">
                            <path d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>
                @error('password')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <label style="display:flex;align-items:center;gap:8px;margin:0 0 18px;font-weight:400">
                <input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya
            </label>
            <button class="btn" type="submit" style="width:100%">Masuk</button>
        </form>
    </section>

    <script>
        (function () {
            const input = document.getElementById('password');
            const toggle = document.getElementById('toggle-password');
            const eyeOpen = document.getElementById('password-eye-open');
            const eyeOff = document.getElementById('password-eye-off');

            toggle.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                toggle.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                eyeOpen.style.display = isHidden ? 'none' : '';
                eyeOff.style.display = isHidden ? '' : 'none';
                input.focus();
            });
        })();
    </script>
@endsection
