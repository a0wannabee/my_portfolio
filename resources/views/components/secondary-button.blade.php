<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-neutral-200 rounded-full font-semibold text-xs text-ink uppercase tracking-widest hover:bg-neutral-50 focus:outline-none focus:ring-4 focus:ring-brand-100 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
