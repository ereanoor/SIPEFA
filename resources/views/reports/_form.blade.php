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

    <div @if (! empty($enableDuplicateCheck)) x-show="!serverWarningVisible" @endif class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ isset($report) ? route('reports.show', $report) : route('reports.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
            Batal
        </a>
        <x-primary-button class="rounded-full px-5 py-2.5">
            {{ $submitLabel ?? 'Kirim Laporan' }}
        </x-primary-button>
    </div>
</div>
