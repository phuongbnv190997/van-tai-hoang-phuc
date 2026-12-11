<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Quản trị — Hoàng Phúc')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['"Be Vietnam Pro"', 'sans-serif'] },
          colors: {
            brand: { 950: '#091426', 900: '#0F2342', 800: '#163461' },
            accent: { 600: '#C84B11', 500: '#E05A1B', 400: '#F27236' }
          }
        }
      }
    };
  </script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
  <header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
      <div class="flex items-center gap-6">
        <a href="{{ route('admin.projects.index') }}" class="text-base font-extrabold text-brand-900">
          HOÀNG PHÚC <span class="text-xs font-semibold text-accent-600">CRUD</span>
        </a>
        <nav class="flex items-center gap-4 text-sm font-semibold">
          <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'text-accent-600' : 'text-slate-600 hover:text-brand-900' }}">
            Dự án
          </a>
          <a href="{{ route('admin.quotes.index') }}" class="{{ request()->routeIs('admin.quotes.*') ? 'text-accent-600' : 'text-slate-600 hover:text-brand-900' }}">
            Yêu cầu báo giá
          </a>
        </nav>
      </div>
      <a href="{{ route('home') }}" target="_blank" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        Xem trang chủ →
      </a>
    </div>
  </header>

  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    @if (session('success'))
      <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <div class="font-bold">Vui lòng kiểm tra lại thông tin:</div>
        <ul class="mt-1 list-disc pl-5 space-y-0.5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>