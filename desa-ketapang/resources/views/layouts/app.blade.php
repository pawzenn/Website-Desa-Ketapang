<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Desa Ketapang')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
  <x-navbar />

  <main class="pt-20">
    @yield('content')
  </main>

  @include('partials.footer')
</body>
</html>
