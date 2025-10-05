@props(['href', 'active' => false])
@php
     = 'group flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-indigo-500';
     = 
        ? 'bg-indigo-600 text-white shadow-sm'
        : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700';
@endphp
<a href="{{  }}" {{ ->merge(['class' =>  . ' ' . ]) }} aria-current="{{  ? 'page' : 'false' }}">
    <span class="truncate">{{  }}</span>
</a>