@props(['photos' => []])

@php
  $photos = is_array($photos) ? $photos : [];
@endphp

<div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-3">
  @if(count($photos) === 0)
    <div class="h-64 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
      Tidak ada foto
    </div>
  @else
    <div class="relative overflow-hidden rounded-2xl">
      <div class="flex gap-3 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2">
        @foreach($photos as $src)
          <div class="snap-start shrink-0 w-[85%] md:w-[70%] lg:w-[60%]">
            <div class="aspect-[16/10] bg-slate-100 overflow-hidden rounded-2xl">
              <img src="{{ $src }}" class="h-full w-full object-cover" alt="Foto lokasi">
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-2 flex items-center gap-2 px-1">
        <span class="text-xs text-slate-500">Geser untuk melihat foto lainnya</span>
      </div>
    </div>
  @endif
</div>
