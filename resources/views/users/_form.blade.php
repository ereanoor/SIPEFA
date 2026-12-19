@use('App\Models\User')

@php
    $isEdit = isset($user);
    $isSelf = $isEdit && Auth::id() === $user->id;
@endphp

<div class="space-y-5">
    <div>
        <x-input-label for="name" value="Nama Lengkap" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1.5 block w-full"
            :value="old('name', $user->name ?? '')"
            placeholder="Contoh: Budi Santoso, S.Kom."
            required
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1.5 block w-full"
                :value="old('email', $user->email ?? '')"
                placeholder="nama@example.test"
                required
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="role" value="Peran Pengguna" />
            <select
                id="role"
                name="role"
                class="mt-1.5 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
                required
            >
                <option value="{{ User::ROLE_PELAPOR }}" @selected(old('role', $user->role ?? User::ROLE_PELAPOR) === User::ROLE_PELAPOR) @disabled($isSelf)>
                    Pelapor (Mahasiswa / Dosen)
                </option>
                <option value="{{ User::ROLE_PETUGAS }}" @selected(old('role', $user->role ?? '') === User::ROLE_PETUGAS)>
                    Petugas (Pengelola / Admin)
                </option>
            </select>
            @if ($isSelf)
                <p class="mt-1 text-xs text-slate-500">Anda tidak dapat menurunkan peran akun Anda sendiri.</p>
            @endif
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="password" :value="$isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi'" />
            <x-text-input
                id="password"
                name="password"
                type="password"
                class="mt-1.5 block w-full"
                :required="! $isEdit"
                autocomplete="new-password"
                :placeholder="$isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Minimal 8 karakter'"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-text-input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1.5 block w-full"
                :required="! $isEdit"
                autocomplete="new-password"
                placeholder="Ulangi kata sandi"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
            Batal
        </a>
        <x-primary-button class="rounded-full px-5 py-2.5">
            {{ $submitLabel ?? 'Simpan Akun' }}
        </x-primary-button>
    </div>
</div>
