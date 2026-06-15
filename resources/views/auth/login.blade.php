<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-100">Bienvenido de nuevo</h1>
        <p class="mt-1 text-sm text-zinc-400">Ingresa tus credenciales para acceder</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Correo Electrónico" class="mb-1.5" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nombre@ejemplo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-400 text-xs" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <x-input-label for="password" value="Contraseña" />
                @if (Route::has('password.request'))
                    <a class="text-xs text-cyan-400 hover:text-cyan-300 transition-colors duration-150 underline underline-offset-4" href="{{ route('password.request') }}">
                        ¿La olvidaste?
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-400 text-xs" />
        </div>

        <div class="block">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input id="remember_me" type="checkbox" class="rounded border-zinc-800 bg-[#18181b] text-cyan-500 focus:ring-cyan-500/20 shadow-sm" name="remember">
                <span class="ms-2 text-sm text-zinc-400 hover:text-zinc-300 transition-colors">Recordar sesión</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full inline-flex items-center justify-center py-3 bg-cyan-500 hover:bg-cyan-400 text-zinc-950 font-bold text-sm uppercase tracking-widest rounded-xl shadow-[0_4px_20px_rgba(34,211,238,0.2)] transition-all duration-200 hover:shadow-[0_4px_25px_rgba(34,211,238,0.4)] focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 focus:ring-offset-[#121214] active:bg-cyan-600">
                Iniciar Sesión
            </button>
        </div>

        <div class="text-center pt-2">
            <p class="text-sm text-zinc-500">
                ¿No tienes una cuenta? 
                <a href="{{ route('register') }}" class="text-cyan-400 hover:text-cyan-300 font-medium transition-colors">
                    Regístrate aquí
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>