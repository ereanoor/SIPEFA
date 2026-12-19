@if (session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-5">
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-sm text-emerald-900 flex items-center gap-3 shadow-sm" role="alert">
            <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 text-xs font-bold">&#10003;</span>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-5">
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-900 flex items-center gap-3 shadow-sm" role="alert">
            <span class="w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center shrink-0 text-xs font-bold">!</span>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    </div>
@endif
