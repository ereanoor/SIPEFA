<div class="space-y-5">
    <div>
        <x-input-label for="building" value="Nama Gedung" />
        <x-text-input
            id="building"
            name="building"
            type="text"
            class="mt-1.5 block w-full"
            :value="old('building', $location->building ?? '')"
            placeholder="Contoh: Gedung Fakultas Teknik"
            required
        />
        <x-input-error :messages="$errors->get('building')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="room" value="Nama Ruangan / Area" />
        <x-text-input
            id="room"
            name="room"
            type="text"
            class="mt-1.5 block w-full"
            :value="old('room', $location->room ?? '')"
            placeholder="Contoh: Ruang Kuliah 101"
            required
        />
        <x-input-error :messages="$errors->get('room')" class="mt-2" />
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('locations.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
            Batal
        </a>
        <x-primary-button class="rounded-full px-5 py-2.5">
            {{ $submitLabel ?? 'Simpan' }}
        </x-primary-button>
    </div>
</div>
