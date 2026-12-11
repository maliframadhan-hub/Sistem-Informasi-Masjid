@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-gold-500 text-start text-base font-medium text-masjid-800 bg-masjid-50 focus:outline-none focus:text-masjid-900 focus:bg-masjid-100 focus:border-gold-600 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-600 hover:text-masjid-800 hover:bg-masjid-50 hover:border-masjid-200 focus:outline-none focus:text-masjid-800 focus:bg-masjid-50 focus:border-masjid-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
