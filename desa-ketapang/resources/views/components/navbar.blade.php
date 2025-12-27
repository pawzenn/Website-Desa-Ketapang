<nav class="fixed top-0 inset-x-0 z-50">
  <div class="mx-auto max-w-7xl px-4">
    <div class="mt-3 rounded-2xl bg-white/80 backdrop-blur border border-slate-200 shadow-sm">
      <div class="flex items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500"></div>
          <div class="leading-tight">
            <div class="font-extrabold tracking-tight">Desa Ketapang</div>
            <div class="text-xs text-slate-500">Portal Informasi & Peta Digital</div>
          </div>
        </a>

        <div class="hidden md:flex items-center gap-2 text-sm font-semibold">
          <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('home') }}">Beranda</a>
          <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('wisata.index') }}">Wisata</a>
          <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('homestay.index') }}">Homestay</a>
          <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('umkm.index') }}">UMKM</a>
          <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('bencana.index') }}">Bencana</a>
        </div>

        <div class="md:hidden">
          <a class="px-3 py-2 rounded-xl bg-blue-600 text-white text-sm font-bold" href="{{ route('wisata.index') }}">
            Mulai
          </a>
        </div>
      </div>
    </div>
  </div>
</nav>
