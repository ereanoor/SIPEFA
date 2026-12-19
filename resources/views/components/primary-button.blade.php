<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#0b234d] border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#133473] focus:bg-[#133473] active:bg-[#071836] focus:outline-none focus:ring-2 focus:ring-[#0b234d] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
