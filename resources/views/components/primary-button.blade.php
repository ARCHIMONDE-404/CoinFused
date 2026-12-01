<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-plum-500 to-plum-600 border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm shadow-plum-500/25 hover:from-plum-600 hover:to-plum-700 focus:outline-none focus:ring-2 focus:ring-plum-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
