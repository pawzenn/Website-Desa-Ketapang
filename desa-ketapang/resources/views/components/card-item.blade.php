@props(['item', 'routeName'])

@php
  $thumb = $item['photos'][0] ?? null;
@endphp

<a href="{{ route($routeName, ['slug' => $item['slug']]) }}"
   class="group block rounded-3xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:shadow-md transition">
  <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
    @if($thumb)
      <img src="{{ $thumb }}" alt="{{ $item['nama'] ?? 'Item' }}"
           class="h-full w-full object-cover group-hover:scale-[1.03] transition">
    @else
      <div class="h-full w-full flex items-center justify-center text-slate-400 text-sm">No Image</div>
    @endif
  </div>
  <div class="p-4">
    <div class="font-extrabold tracking-tight text-slate-900">
      {{ $item['nama'] ?? '-' }}
    </div>
    <div class="mt-1 text-sm text-slate-600 line-clamp-2">
      {{ $item['deskripsi'] ?? '' }}
    </div>
  </div>
</a>
