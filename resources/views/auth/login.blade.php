@extends('layouts.guest')

@section('title', 'Masuk - Sistem Pengaduan Sarana Sekolah')

@section('content')

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm px-6 py-8 sm:px-8">

        {{-- Judul --}}
        <div class="text-center mb-6">
            <h2 class="text-xl font-bold text-slate-800">Masuk ke Akun</h2>
            <p class="text-sm text-slate-500 mt-1">Login sebagai Admin / Siswa / Guru / Petugas</p>
        </div>

        {{-- Flash success --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error umum --}}
        @if ($errors->has('login'))
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3">
                {{ $errors->first('login') }}
            </div>
        @endif

        <form id="loginForm" method="POST" action="{{ route('login.post') }}" class="space-y-4" novalidate>
            @csrf

            {{-- Email / NIS / NIP --}}
            <div>
                <label for="login" class="block text-sm font-medium text-slate-700 mb-1">
                    Email / NIS / NIP
                </label>
                <input
                    id="login"
                    name="login"
                    type="text"
                    value="{{ old('login') }}"
                    placeholder="Masukkan email, NIS, atau NIP"
                    autocomplete="username"
                    class="w-full px-3 py-2.5 text-sm rounded-lg border border-slate-300 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                >
                <p id="loginError" class="text-xs text-red-600 mt-1 hidden"></p>
                @error('login')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        class="w-full px-3 py-2.5 pr-24 text-sm rounded-lg border border-slate-300 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-[#1e3a8a] hover:text-[#1e40af] focus:outline-none"
                    >
                        Lihat
                    </button>
                </div>
                <p id="passwordError" class="text-xs text-red-600 mt-1 hidden"></p>
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lupa password --}}
            <div class="text-right">
                <span class="text-xs text-slate-500">Hubungi Admin sekolah jika lupa password.</span>
            </div>

            {{-- Tombol LOGIN --}}
            <button
                type="submit"
                class="w-full bg-[#1e3a8a] hover:bg-[#1e40af] text-white font-semibold text-sm uppercase tracking-wider rounded-lg py-3 transition shadow-sm"
            >
                Login
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-4">
            Redirect otomatis ke Dashboard sesuai role setelah login.
        </p>
    </div>

    <script>
        // C1: Toggle Show/Hide Password
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            this.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
        });

        // C2: Validasi Client-Side Sebelum Submit
        const loginForm = document.getElementById('loginForm');
        const loginInput = document.getElementById('login');
        const loginError = document.getElementById('loginError');
        const passwordError = document.getElementById('passwordError');

        loginForm.addEventListener('submit', function (e) {
            let isValid = true;

            // Reset pesan error dan border
            loginError.classList.add('hidden');
            passwordError.classList.add('hidden');
            loginInput.classList.remove('border-red-500');
            passwordInput.classList.remove('border-red-500');

            // Cek kolom Email / NIS / NIP
            if (loginInput.value.trim() === '') {
                loginError.textContent = 'Email, NIS, atau NIP wajib diisi sebelum masuk.';
                loginError.classList.remove('hidden');
                loginInput.classList.add('border-red-500');
                isValid = false;
            }

            // Cek kolom Password
            if (passwordInput.value.trim() === '') {
                passwordError.textContent = 'Password wajib diisi.';
                passwordError.classList.remove('hidden');
                passwordInput.classList.add('border-red-500');
                isValid = false;
            } else if (passwordInput.value.length < 6) {
                passwordError.textContent = 'Password minimal terdiri dari 6 karakter.';
                passwordError.classList.remove('hidden');
                passwordInput.classList.add('border-red-500');
                isValid = false;
            }

            // Tahan pengiriman form ke server jika tidak valid
            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>

@endsection