@props(['href', 'active' => false])

@php
    $baseClass = 'group flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-indigo-500';
    $stateClass = $active
        ? 'bg-indigo-600 text-white shadow-sm'
        : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClass . ' ' . $stateClass]) }} @if($active) aria-current="page" @endif>
    <span class="truncate">{{ $slot }}</span>
</a>
