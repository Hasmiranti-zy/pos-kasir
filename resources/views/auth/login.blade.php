<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-5 text-center">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Masuk ke Sistem POS</h2>
        <p class="text-xs sm:text-sm text-gray-600 mt-1">Silakan gunakan akun Admin atau Kasir</p>
    </div>

    <!-- Quick Login Helper Pills for Mobile/Tablet Testing -->
    <div class="mb-5 p-3 sm:p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs" x-data="{
        fill(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }
    }">
        <p class="font-bold text-emerald-800 mb-2">Pintasan Akun Dummy (Klik untuk Isi Cepat):</p>
        <div class="grid grid-cols-2 gap-2">
            <button type="button" @click="fill('admin@pos.test', 'password')" class="py-2 px-2.5 rounded-lg bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold transition text-center shadow-2xs active:scale-95 text-[11px] sm:text-xs">
                Admin
            </button>
            <button type="button" @click="fill('kasir@pos.test', 'password')" class="py-2 px-2.5 rounded-lg bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold transition text-center shadow-2xs active:scale-95 text-[11px] sm:text-xs">
                Kasir
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full text-sm rounded-xl py-2.5" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@pos.test" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full text-sm rounded-xl py-2.5"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between text-xs">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-xs focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-gray-600">{{ __('Ingat saya') }}</span>
            </label>

            <a href="{{ route('landing') }}" class="text-gray-500 hover:text-gray-800 underline">
                &larr; Beranda
            </a>
        </div>

        <div class="pt-1">
            <button type="submit" class="w-full justify-center py-3 px-4 border border-transparent rounded-xl shadow-xs text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-hidden transition active:scale-98">
                {{ __('Masuk ke POS') }}
            </button>
        </div>
    </form>
</x-guest-layout>
