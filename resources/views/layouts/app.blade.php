<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', $companyInfo['name'] ?? 'Công ty Vận tải Quảng cáo Hoàng Phúc')</title>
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
            brand: {
              950: '#091426',
              900: '#0F2342',
              800: '#163461',
              700: '#1E4682',
              600: '#2558A3',
            },
            accent: {
              600: '#C84B11',
              500: '#E05A1B',
              400: '#F27236',
            },
            surface: {
              DEFAULT: '#F8FAFC',
              card: '#FFFFFF',
              muted: '#F1F5F9',
            }
          }
        }
      }
    };
  </script>
  @stack('styles')
</head>
<body class="bg-surface text-slate-800 antialiased selection:bg-accent-500 selection:text-white">
  @yield('content')
  @stack('scripts')
</body>
</html>