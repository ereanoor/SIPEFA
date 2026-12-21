@use('App\Models\Report')

<div class="space-y-5">
    <div>
        <x-input-label for="title" value="Judul Laporan" />
        <x-text-input
            id="title"
            name="title"
            type="text"
            class="mt-1.5 block w-full"
            :value="old('title', $report->title ?? '')"
            placeholder="Contoh: AC Ruang Kuliah 101 tidak dingin"
            required
        />
        <p class="mt-1.5 text-xs text-slate-500">Minimal 5 karakter, jelaskan masalah secara singkat dan spesifik.</p>
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="location_id" value="Lokasi Fasilitas" />
            <select
                id="location_id"
                name="location_id"
                @if (! empty($enableDuplicateCheck))
                    x-model="locationId"
                    @change="checkDuplicates()"
                @endif
                class="mt-1.5 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
                required
            >
                <option value="">-- Pilih Lokasi --</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected((string) old('location_id', $report->location_id ?? '') === (string) $location->id)>
                        {{ $location->full_name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('location_id')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="category" value="Kategori Kerusakan" />
            <select
                id="category"
                name="category"
                @if (! empty($enableDuplicateCheck))
                    x-model="category"
                    @change="checkDuplicates()"
                @endif
                class="mt-1.5 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
                required
            >
                <option value="">-- Pilih Kategori --</option>
                @foreach (Report::CATEGORY_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('category', $report->category ?? '') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="priority" value="Tingkat Prioritas" />
        <select
            id="priority"
            name="priority"
            class="mt-1.5 block w-full sm:max-w-xs border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
            required
        >
            @foreach (Report::PRIORITY_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $report->priority ?? Report::PRIORITY_SEDANG) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('priority')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi Kerusakan" />
        <textarea
            id="description"
            name="description"
            rows="4"
            class="mt-1.5 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
            placeholder="Jelaskan kondisi kerusakan, bagian yang terdampak, atau sejak kapan terjadi (minimal 10 karakter)..."
            required
        >{{ old('description', $report->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div x-data="{ previewUrl: null }">
        <x-input-label for="photo" value="Bukti Foto Kerusakan (Opsional)" />
        <div class="mt-1.5 rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-4 space-y-3">
            <input
                id="photo"
                name="photo"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @change="const f = $event.target.files[0]; previewUrl = f ? URL.createObjectURL(f) : null"
                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0b234d] file:text-white hover:file:bg-[#153e85] cursor-pointer"
            />
            <p class="text-xs text-slate-500">
                Format yang didukung: JPG, PNG, atau WEBP (maksimal 2 MB). Foto membantu petugas memverifikasi kondisi kerusakan lebih cepat.
            </p>

            <template x-if="previewUrl">
                <div class="pt-1">
                    <div class="text-[11px] font-semibold text-[#0b234d] mb-1">Pratinjau foto baru:</div>
                    <img :src="previewUrl" alt="Pratinjau bukti foto" class="max-h-48 rounded-xl border border-slate-200 object-cover" />
                </div>
            </template>

            @if (isset($report) && $report->photo_path)
                <div class="pt-2 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center gap-3">
                    <img src="{{ $report->photoUrl() }}" alt="Bukti foto saat ini" class="h-20 w-28 rounded-xl border border-slate-200 object-cover shrink-0" />
                    <div class="space-y-1.5 text-xs">
                        <div class="font-semibold text-slate-700">Foto bukti saat ini terpasang.</div>
                        <label class="inline-flex items-center gap-2 text-rose-700 cursor-pointer">
                            <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            <span>Hapus foto saat ini</span>
                        </label>
                    </div>
                </div>
            @endif
        </div>
        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
    </div>

    <div @if (! empty($enableDuplicateCheck)) x-show="!serverWarningVisible" @endif class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ isset($report) ? route('reports.show', $report) : route('reports.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
            Batal
        </a>
        <x-primary-button class="rounded-full px-5 py-2.5">
            {{ $submitLabel ?? 'Kirim Laporan' }}
        </x-primary-button>
    </div>
</div>
