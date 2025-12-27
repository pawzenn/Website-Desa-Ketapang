@extends('layouts.app')
@section('title', 'Desa Ketapang')

@section('content')
<div class="mx-auto max-w-7xl px-4">
  <!-- HERO -->
  <section class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-blue-700 via-blue-600 to-cyan-500 text-white shadow-lg">
    <div class="absolute inset-0 opacity-20">
      <div class="absolute -top-20 -left-20 h-72 w-72 rounded-full bg-white blur-3xl"></div>
      <div class="absolute -bottom-24 -right-20 h-80 w-80 rounded-full bg-white blur-3xl"></div>
    </div>
    <div class="relative px-6 py-16 md:px-12 md:py-24">
      <div class="max-w-2xl">
        <div class="text-sm/6 font-semibold text-white/90">Peta Digital Desa Ketapang</div>
        <h1 class="mt-3 text-4xl md:text-6xl font-black tracking-tight">Jelajahi Desa Ketapang</h1>
        <p class="mt-4 text-white/90 md:text-lg">
          Temukan Wisata, Homestay, UMKM, dan Informasi Bencana melalui halaman yang interaktif dan mudah digunakan.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <a href="{{ route('wisata.index') }}"
             class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-white text-blue-700 font-extrabold shadow hover:shadow-md transition">
            Mulai Jelajah
          </a>
          <a href="#highlight"
             class="inline-flex items-center justify-center px-6 py-3 rounded-2xl border border-white/30 bg-white/10 font-bold hover:bg-white/15 transition">
            Lihat Preview
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- HIGHLIGHT SLIDERS -->
  <section id="highlight" class="mt-12 space-y-10">
    <div class="flex items-end justify-between gap-4">
      <div>
        <h2 class="text-2xl md:text-3xl font-black tracking-tight">Preview Lokasi</h2>
        <p class="text-slate-600">Geser kartu untuk melihat beberapa lokasi unggulan.</p>
      </div>
    </div>

    <!-- Wisata -->
    <div>
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-extrabold">Wisata</h3>
        <a href="{{ route('wisata.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat semua</a>
      </div>
      <div class="mt-4 flex gap-4 overflow-x-auto snap-x snap-mandatory pb-2">
        @forelse($wisata as $it)
          <div class="snap-start shrink-0 w-[80%] md:w-[45%] lg:w-[32%]">
            <x-card-item :item="$it" routeName="wisata.show" />
          </div>
        @empty
          <div class="text-slate-500 text-sm">Belum ada data wisata.</div>
        @endforelse
      </div>
    </div>

    <!-- Homestay -->
    <div>
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-extrabold">Homestay</h3>
        <a href="{{ route('homestay.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat semua</a>
      </div>
      <div class="mt-4 flex gap-4 overflow-x-auto snap-x snap-mandatory pb-2">
        @forelse($homestay as $it)
          <div class="snap-start shrink-0 w-[80%] md:w-[45%] lg:w-[32%]">
            <x-card-item :item="$it" routeName="homestay.show" />
          </div>
        @empty
          <div class="text-slate-500 text-sm">Belum ada data homestay.</div>
        @endforelse
      </div>
    </div>

    <!-- UMKM -->
    <div>
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-extrabold">UMKM</h3>
        <a href="{{ route('umkm.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat semua</a>
      </div>
      <div class="mt-4 flex gap-4 overflow-x-auto snap-x snap-mandatory pb-2">
        @forelse($umkm as $it)
          <div class="snap-start shrink-0 w-[80%] md:w-[45%] lg:w-[32%]">
            <x-card-item :item="$it" routeName="umkm.show" />
          </div>
        @empty
          <div class="text-slate-500 text-sm">Belum ada data UMKM.</div>
        @endforelse
      </div>
    </div>

    <!-- Bencana (1 item) -->
    <div>
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-extrabold">Bencana</h3>
        <a href="{{ route('bencana.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat</a>
      </div>
      <div class="mt-4">
        @if(isset($bencana[0]))
          <div class="max-w-md">
            <x-card-item :item="$bencana[0]" routeName="bencana.show" />
          </div>
        @else
          <div class="text-slate-500 text-sm">Belum ada data bencana.</div>
        @endif
      </div>
    </div>
  </section>
</div>
@endsection
