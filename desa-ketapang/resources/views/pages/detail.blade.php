@extends('layouts.app')
@section('title', ($item['nama'] ?? 'Detail') . ' - Desa Ketapang')

@section('content')
<div class="mx-auto max-w-7xl px-4">
  <section class="rounded-[2rem] bg-white border border-slate-200 shadow-sm p-6 md:p-10">
    <div class="flex items-center justify-between gap-4">
      <a href="{{ route($backRouteName) }}" class="text-sm font-bold text-blue-700 hover:underline">← Kembali</a>
      <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-700">{{ $category }}</span>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
      <div>
        <h1 class="text-3xl md:text-4xl font-black tracking-tight">
          {{ $item['nama'] ?? '-' }}
        </h1>
        <p class="mt-3 text-slate-600">
          {{ $item['deskripsi'] ?? '' }}
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
          <a href="#rute"
             class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-blue-600 text-white font-extrabold hover:bg-blue-700 transition">
            Lihat Rute
          </a>

          @if($gmaps)
            <a href="{{ $gmaps }}" target="_blank"
               class="inline-flex items-center justify-center px-6 py-3 rounded-2xl border border-slate-200 bg-white font-extrabold hover:bg-slate-50 transition">
              Rute dari Lokasi Saya
            </a>
          @endif
        </div>

        <div class="mt-6 text-sm text-slate-500">
          Tips: tombol “Lihat Rute” akan membawa kamu ke preview peta di bawah.
        </div>
      </div>

      <div>
        <!-- Kotak putih = Galeri foto -->
        <x-gallery :photos="($item['photos'] ?? [])" />
      </div>
    </div>

    <!-- SECTION RUTE (scroll ke bawah) -->
    <div id="rute" class="mt-12 pt-8 border-t border-slate-200">
      <div class="flex items-end justify-between gap-4">
        <div>
          <h2 class="text-2xl font-black tracking-tight">Rute Lokasi</h2>
          <p class="mt-1 text-slate-600">Preview peta (gambar) dan tombol untuk membuka Google Maps.</p>
        </div>
        @if($gmaps)
          <a href="{{ $gmaps }}" target="_blank"
             class="hidden md:inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-blue-600 text-white font-extrabold hover:bg-blue-700 transition">
            Rute dari Lokasi Saya
          </a>
        @endif
      </div>

      <div class="mt-5 rounded-3xl overflow-hidden border border-slate-200 bg-slate-50">
        @php $mp = $item['map_preview'] ?? null; @endphp
        @if($mp)
          <img src="{{ $mp }}" alt="Preview peta" class="w-full h-auto">
        @else
          <div class="p-10 text-slate-500 text-sm">Preview peta belum tersedia.</div>
        @endif
      </div>

      @if($gmaps)
        <div class="mt-5 md:hidden">
          <a href="{{ $gmaps }}" target="_blank"
             class="inline-flex w-full items-center justify-center px-6 py-3 rounded-2xl bg-blue-600 text-white font-extrabold hover:bg-blue-700 transition">
            Rute dari Lokasi Saya
          </a>
        </div>
      @endif
    </div>
  </section>
</div>
@endsection
