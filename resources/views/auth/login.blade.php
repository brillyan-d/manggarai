<x-layouts.guest>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h2>
        <p class="text-gray-500 text-sm">Masuk untuk mengelola pesanan Anda.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Email</label>
            <input id="email" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 placeholder-gray-400 focus:outline-none transition-colors bg-transparent" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Password</label>
            <input id="password" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 placeholder-gray-400 focus:outline-none transition-colors bg-transparent"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="********" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4 mb-8">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-500 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary" href="{{ route('password.request') }}">
                    Lupa Password?
                </a>
            @endif

            <button type="submit" class="btn-primary py-3 px-8 rounded-full shadow-lg">
                Masuk
            </button>
        </div>

        <div class="mt-8 text-center text-sm text-gray-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-primary hover:underline">Daftar Sekarang</a>
        </div>
    </form>
</x-layouts.guest>
