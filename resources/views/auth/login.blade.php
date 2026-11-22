<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Masuk ke Sistem POS</h2>
        <p class="text-sm text-gray-600 mt-1">Silakan gunakan akun Admin atau Kasir</p>
    </div>

    <!-- Quick Login Helper Pills for Praktikum / Testing -->
    <div class="mb-6 p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-xs" x-data="{
        fill(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }
    }">
        <p class="font-semibold text-emerald-800 mb-2">Pintasan Akun Dummy (Klik untuk Isi Cepat):</p>
        <div class="flex gap-2">
            <button type="button" @click="fill('admin@pos.test', 'password')" class="flex-1 py-1 px-2 rounded bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-medium transition text-center shadow-xs">
                Admin (admin@pos.test)
            </button>
            <button type="button" @click="fill('kasir@pos.test', 'password')" class="flex-1 py-1 px-2 rounded bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-medium transition text-center shadow-xs">
                Kasir (kasir@pos.test)
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@pos.test" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-xs focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
            </label>

            <a href="{{ route('landing') }}" class="text-xs text-gray-500 hover:text-gray-800 underline">
                &larr; Ke Landing Page
            </a>
        </div>

        <div>
            <button type="submit" class="w-full justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-xs text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                {{ __('Masuk ke POS') }}
            </button>
        </div>
    </form>
</x-guest-layout>
