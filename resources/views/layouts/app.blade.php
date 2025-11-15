<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hidup Hemat - @yield('title')</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body { 
      font-family: 'Inter', system-ui;
      background: linear-gradient(180deg, #E8F1D4 0%, #BFD8A6 100%);
    }

    .card-soft { 
      background: rgba(255, 247, 233, 0.85); 
      backdrop-filter: blur(8px); 
      border: 1px solid rgba(123, 142, 73, 0.15);
    }

    .film-shadow { 
      box-shadow: 0 6px 18px rgba(85,107,47,0.14);
    }

    .muted { color: #5f5f5f; }

    .btn-green {
      background: #7A8F49;
      color: white;
    }
    .btn-green:hover {
      background: #556B2F;
    }

    .badge-green {
      background: #BFD8A6;
      color: #556B2F;
    }

  </style>
</head>
<body class="min-h-screen">

  <header class="py-6 mb-6 bg-[#E8F1D4]/70 backdrop-blur-md shadow-sm">
    <div class="container mx-auto px-4 flex items-center justify-between">
      <a href="{{ route('barang.index') }}" class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-md bg-gradient-to-br from-[#BFD8A6] to-[#7A8F49] flex items-center justify-center film-shadow">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-1.343 3-3S13.657 2 12 2 9 3.343 9 5s1.343 3 3 3zM6 20h12" />
          </svg>
        </div>
        <div>
          <div class="text-lg font-semibold text-[#556B2F]">Hidup Hemat</div>
          <div class="text-xs muted">Simpan, Catat, dan Cerita</div>
        </div>
      </a>

      <nav class="flex items-center gap-4">
        <a href="{{ route('barang.index') }}" class="text-sm px-3 py-2 rounded-md hover:bg-[#BFD8A6]/40 card-soft">Barang</a>
        <a href="{{ route('diary.index') }}" class="text-sm px-3 py-2 rounded-md hover:bg-[#BFD8A6]/40 card-soft">Diary</a>
      </nav>
    </div>
  </header>

  <main class="container mx-auto px-4 pb-12">
    @if (session('success'))
      <div class="mb-6">
        <div class="p-4 rounded-md bg-green-50 border border-green-100 text-green-800">
          {{ session('success') }}
        </div>
      </div>
    @endif
    @yield('content')
  </main>

  <footer class="mt-12 py-8">
    <div class="container mx-auto px-4 text-center muted text-sm">
      © {{ date('Y') }} Hidup Hemat — Talitha Jangan Boros🌿
    </div>
  </footer>

</body>
</html>
