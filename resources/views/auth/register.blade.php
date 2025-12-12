<x-layouts.guest>
    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h2>
        <p class="text-gray-500 text-sm">Bergabunglah dengan kami untuk pengalaman terbaik.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-6">
            <label for="name" class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Nama Lengkap</label>
            <input id="name" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 placeholder-gray-400 focus:outline-none transition-colors bg-transparent" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Email</label>
            <input id="email" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 placeholder-gray-400 focus:outline-none transition-colors bg-transparent" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Password</label>
            <input id="password" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 placeholder-gray-400 focus:outline-none transition-colors bg-transparent"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="********" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-8">
            <label for="password_confirmation" class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 placeholder-gray-400 focus:outline-none transition-colors bg-transparent"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="********" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <a class="underline text-sm text-gray-500 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary" href="{{ route('login') }}">
                Sudah punya akun?
            </a>

            <button type="submit" class="btn-primary py-3 px-8 rounded-full shadow-lg">
                Daftar
            </button>
        </div>
    </form>
</x-layouts.guest>
