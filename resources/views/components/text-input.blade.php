@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm bg-white text-plum-900']) }}>
