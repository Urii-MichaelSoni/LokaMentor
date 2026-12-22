<x-layouts::auth title="Daftar">
    <div class="flex flex-col gap-6">
        <x-auth-header title="Buat akun LokaMentor" description="Isi data di bawah untuk mulai bergabung" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Peran -->
            @php($role = old('role'))
            <fieldset class="flex flex-col gap-2">
                <legend class="mb-2 text-sm font-medium text-zinc-800 dark:text-white">Saya mendaftar sebagai</legend>

                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="guru" class="peer sr-only" @checked($role === 'guru') required>
                        <span class="flex h-full flex-col gap-1 rounded-xl border border-zinc-200 bg-white p-4 text-sm transition peer-checked:border-teal-600 peer-checked:ring-2 peer-checked:ring-teal-600 peer-focus-visible:ring-2 peer-focus-visible:ring-teal-600 dark:border-zinc-700 dark:bg-zinc-900">
                            <span class="font-semibold text-zinc-900 dark:text-white">Guru / Mentor</span>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400">Saya ingin mengajar dan mencari murid</span>
                        </span>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="murid" class="peer sr-only" @checked($role === 'murid') required>
                        <span class="flex h-full flex-col gap-1 rounded-xl border border-zinc-200 bg-white p-4 text-sm transition peer-checked:border-teal-600 peer-checked:ring-2 peer-checked:ring-teal-600 peer-focus-visible:ring-2 peer-focus-visible:ring-teal-600 dark:border-zinc-700 dark:bg-zinc-900">
                            <span class="font-semibold text-zinc-900 dark:text-white">Murid / Orang Tua</span>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400">Saya ingin mencari guru atau mentor</span>
                        </span>
                    </label>
                </div>

                @error('role')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </fieldset>

            <!-- Name -->
            <flux:input
                name="name"
                label="Nama lengkap"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                placeholder="Nama lengkap kamu"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                label="Alamat email"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@contoh.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                label="Kata sandi"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Kata sandi"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                label="Ulangi kata sandi"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    Buat akun
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>Sudah punya akun?</span>
            <flux:link :href="route('login')" wire:navigate>Masuk</flux:link>
        </div>
    </div>
</x-layouts::auth>
