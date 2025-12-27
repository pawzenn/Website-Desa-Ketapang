@extends('layouts.app')
@section('title', $title . ' - Desa Ketapang')

@section('content')
<div class="mx-auto max-w-7xl px-4">
  <section class="rounded-[2rem] bg-white border border-slate-200 shadow-sm p-6 md:p-10">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
      <div>
        <h1 class="text-3xl md:text-4xl font-black tracking-tight">{{ $title }}</h1>
        <p class="mt-2 text-slate-600">Pilih salah satu lokasi untuk melihat detail dan rute.</p>
      </div>
      <a href="{{ route('home') }}" class="text-sm font-bold text-blue-700 hover:underline">← Kembali ke Beranda</a>
    </div>

    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      @forelse($items as $it)
        <x-card-item :item="$it" :routeName="$showRouteName" />
      @empty
        <div class="text-slate-500">Data belum tersedia.</div>
      @endforelse
    </div>
  </section>
</div>
@endsection
