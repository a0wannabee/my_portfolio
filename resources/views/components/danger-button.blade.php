<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-red-600 border border-red-600 rounded-full font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-100 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
