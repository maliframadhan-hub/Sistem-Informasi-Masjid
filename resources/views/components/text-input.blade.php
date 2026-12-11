@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 focus:border-masjid-700 focus:ring-masjid-700 rounded-md shadow-sm']) }}>
