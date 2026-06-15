@props(['disabled' => false])

<input 
    @disabled($disabled) 
    {{ $attributes->merge(['class' => 'w-full rounded-xl border-zinc-800 bg-[#18181b] text-zinc-100 placeholder-zinc-500 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20']) }}
>