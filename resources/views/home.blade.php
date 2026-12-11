@extends('layouts.app')

@section('title', $companyInfo['name'] . ' — Vận tải hàng hóa & Quảng cáo')

@section('content')
  <!-- Header -->
  <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
      <a href="#top" class="flex items-center gap-3 group">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-900 text-white shadow-sm group-hover:bg-brand-800 transition">
          <svg class="h-5 w-5 text-accent-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h8M8 17a2 2 0 11-4 0 2 2 0 014 0zm8 0a2 2 0 104 0 2 2 0 00-4 0zM3 9h13l3 4v4h-2m-1-8V6a1 1 0 00-1-1H4a1 1 0 00-1 1v11h1" />
          </svg>
        </div>
        <div>
          <div class="text-sm font-extrabold tracking-tight text-brand-900 sm:text-base">HOÀNG PHÚC</div>
          <div class="text-[11px] font-medium text-slate-500">Vận tải &amp; Quảng cáo</div>
        </div>
      </a>

      <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
        <a href="#services" class="hover:text-brand-900 transition">Dịch vụ</a>
        <a href="#projects" class="hover:text-brand-900 transition">Dự án</a>
        <a href="#process" class="hover:text-brand-900 transition">Quy trình &amp; Đội xe</a>
        <a href="#quote" class="hover:text-brand-900 transition">Báo giá</a>
        <a href="#contact" class="hover:text-brand-900 transition">Liên hệ</a>
        <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-brand-800 hover:text-accent-600 transition">Quản trị</a>
      </nav>

      <div class="flex items-center gap-2.5">
        <a href="tel:{{ $companyInfo['hotline_raw'] }}" class="hidden items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-brand-900 hover:bg-slate-50 sm:inline-flex">
          <svg class="h-4 w-4 text-accent-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
          </svg>
          {{ $companyInfo['hotline'] }}
        </a>
        <a href="#quote" class="rounded-lg bg-accent-500 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-accent-600 transition sm:text-sm">
          Nhận báo giá
        </a>
        <button id="mobile-menu-btn" type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-700 hover:bg-slate-50 md:hidden" aria-label="Mở menu">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
      <div class="flex flex-col space-y-2.5 text-sm font-medium text-slate-700">
        <a href="#services" class="mobile-nav-link py-1 hover:text-brand-900">Dịch vụ</a>
        <a href="#projects" class="mobile-nav-link py-1 hover:text-brand-900">Dự án</a>
        <a href="#process" class="mobile-nav-link py-1 hover:text-brand-900">Quy trình &amp; Đội xe</a>
        <a href="#quote" class="mobile-nav-link py-1 hover:text-brand-900">Báo giá</a>
        <a href="#contact" class="mobile-nav-link py-1 hover:text-brand-900">Liên hệ</a>
        <a href="{{ route('admin.projects.index') }}" class="py-1 font-semibold text-brand-800">Quản trị CRUD</a>
      </div>
    </div>
  </header>

  <main id="top">
    <!-- Minimalist Hero Banner -->
    <section class="relative overflow-hidden bg-brand-950 text-white">
      <div class="absolute inset-0 bg-cover bg-center opacity-20 mix-blend-luminosity" style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1800&q=80');"></div>
      <div class="relative mx-auto max-w-4xl px-4 py-20 text-center sm:px-6 sm:py-24 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-accent-400">
          Hoàng Phúc · Vận tải &amp; Quảng cáo
        </p>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-5xl sm:leading-[1.14]">
          Vận chuyển chuẩn tuyến,<br class="hidden sm:inline" /> Quảng cáo sắc nét
        </h1>
        <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
          Đồng hành cùng doanh nghiệp giao nhận hàng hóa an toàn đúng lịch và triển khai biển hiệu, nhận diện thương hiệu trọn gói.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
          <a href="#quote" class="rounded-xl bg-accent-500 px-6 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-accent-600 transition">
            Nhận báo giá nhanh
          </a>
          <a href="#projects" class="rounded-xl border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white hover:bg-white/10 transition">
            Xem dự án
          </a>
        </div>
      </div>
    </section>

    <!-- Stats Strip -->
    <section class="border-b border-slate-200 bg-white">
      <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-y divide-slate-200 sm:grid-cols-4 sm:divide-y-0">
        @foreach ($stats as $stat)
          <div class="px-6 py-6 text-center">
            <div class="text-2xl font-extrabold text-brand-900 sm:text-3xl">{{ $stat['value'] }}</div>
            <div class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ $stat['label'] }}</div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- Core Services -->
    <section id="services" class="py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
          <span class="text-xs font-bold uppercase tracking-wider text-accent-600">Năng lực cốt lõi</span>
          <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-brand-900 sm:text-3xl">
            Hai mảng dịch vụ vận hành mạch lạc
          </h2>
          <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base">
            Tối ưu chi phí và thời gian khi bạn cần một đối tác đáng tin cậy cho cả chuỗi cung ứng hàng hóa lẫn nhận diện điểm bán.
          </p>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-2">
          <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
            <div>
              <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-900/10 text-brand-900">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h8M8 17a2 2 0 11-4 0 2 2 0 014 0zm8 0a2 2 0 104 0 2 2 0 00-4 0zM3 9h13l3 4v4h-2m-1-8V6a1 1 0 00-1-1H4a1 1 0 00-1 1v11h1" />
                </svg>
              </div>
              <h3 class="mt-5 text-xl font-bold text-brand-900">Vận tải hàng hóa</h3>
              <p class="mt-2 text-sm leading-relaxed text-slate-600">
                Vận chuyển hàng nguyên chuyến, sự kiện/POSM liên tỉnh với lịch trình rõ ràng.
              </p>
              <ul class="mt-5 space-y-2.5 text-sm text-slate-700">
                <li class="flex items-start gap-2.5">
                  <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-accent-500"></span>
                  <span>Điều xe nhanh cho tuyến nội vùng và liên tỉnh miền Bắc</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-accent-500"></span>
                  <span>Ràng buộc, che phủ và bốc xếp an toàn theo đặc thù hàng hóa</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-accent-500"></span>
                  <span>Cập nhật tiến độ giao nhận và xác nhận chứng từ minh bạch</span>
                </li>
              </ul>
            </div>
            <div class="mt-7 pt-5 border-t border-slate-100">
              <button type="button" data-select-service="transport" class="quick-service-btn text-sm font-semibold text-brand-800 hover:text-accent-600 transition">
                Ước tính cước vận tải →
              </button>
            </div>
          </div>

          <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
            <div>
              <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-500/10 text-accent-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v10a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM8 20h8M12 16v4" />
                </svg>
              </div>
              <h3 class="mt-5 text-xl font-bold text-brand-900">Quảng cáo</h3>
              <p class="mt-2 text-sm leading-relaxed text-slate-600">
                Khảo sát, gia công và lắp đặt biển hiệu mặt dựng, chữ nổi, hộp đèn, pano ngoài trời và hệ thống nhận diện cho cửa hàng, nhà xưởng.
              </p>
              <ul class="mt-5 space-y-2.5 text-sm text-slate-700">
                <li class="flex items-start gap-2.5">
                  <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-brand-700"></span>
                  <span>Vật liệu bền bỉ: khung sắt mạ kẽm, alu, mica, LED, bạt chất lượng cao</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-brand-700"></span>
                  <span>Đội ngũ thi công tuân thủ an toàn lao động và thẩm mỹ hoàn thiện</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-brand-700"></span>
                  <span>Chủ động xe tải chở vật tư cồng kềnh đến thẳng công trình</span>
                </li>
              </ul>
            </div>
            <div class="mt-7 pt-5 border-t border-slate-100">
              <button type="button" data-select-service="advertising" class="quick-service-btn text-sm font-semibold text-brand-800 hover:text-accent-600 transition">
                Ước tính chi phí quảng cáo →
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Projects Portfolio -->
    <section id="projects" class="border-y border-slate-200 bg-white py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <span class="text-xs font-bold uppercase tracking-wider text-accent-600">Hồ sơ năng lực</span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-brand-900 sm:text-3xl">
              Dự án &amp; tuyến triển khai tiêu biểu
            </h2>
          </div>

          <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1 self-start" role="tablist" aria-label="Lọc dự án">
            <button type="button" data-filter="all" class="filter-btn rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $category === 'all' ? 'bg-brand-900 text-white shadow-sm' : 'text-slate-600 hover:text-brand-900' }}">
              Tất cả
            </button>
            <button type="button" data-filter="transport" class="filter-btn rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $category === 'transport' ? 'bg-brand-900 text-white shadow-sm' : 'text-slate-600 hover:text-brand-900' }}">
              Vận tải
            </button>
            <button type="button" data-filter="advertising" class="filter-btn rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $category === 'advertising' ? 'bg-brand-900 text-white shadow-sm' : 'text-slate-600 hover:text-brand-900' }}">
              Quảng cáo
            </button>
          </div>
        </div>

        <div id="projects-grid" class="mt-8 grid gap-6 md:grid-cols-2">
          @foreach ($projects as $project)
            <article class="project-card group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-surface shadow-sm hover:border-brand-700/40 transition" data-project-id="{{ $project->id }}" data-category="{{ $project->category }}">
              <div class="relative h-52 overflow-hidden bg-slate-200">
                <img src="{{ $project->display_image }}" alt="{{ $project->title }}" class="h-full w-full object-cover group-hover:scale-[1.03] transition duration-300" loading="lazy" />
                <span class="absolute left-3.5 top-3.5 rounded-full bg-brand-900/90 px-3 py-1 text-[11px] font-semibold text-white">
                  {{ $project->category_label }}
                </span>
              </div>
              <div class="flex flex-1 flex-col justify-between p-6">
                <div>
                  <div class="text-xs font-medium text-slate-500">{{ $project->location }} · {{ $project->duration }}</div>
                  <h3 class="mt-1.5 text-lg font-bold text-brand-900">{{ $project->title }}</h3>
                  <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $project->summary }}</p>
                </div>
                <div class="mt-5 flex items-center justify-between border-t border-slate-200/80 pt-4">
                  <span class="text-xs font-semibold text-slate-700">Khách hàng: {{ $project->client }}</span>
                  <button type="button" data-open-project="{{ $project->id }}" class="open-project-btn text-sm font-semibold text-accent-600 hover:text-accent-500 transition">
                    Chi tiết →
                  </button>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- Process & Fleet -->
    <section id="process" class="py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
          <div class="lg:col-span-7">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-600">Quy trình làm việc</span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-brand-900 sm:text-3xl">
              4 bước triển khai rõ ràng, đúng tiến độ
            </h2>
            <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base">
              Mỗi yêu cầu đều được tiếp nhận nhanh, khảo sát thực tế khi cần và chốt phương án minh bạch trước khi lăn bánh hoặc thi công.
            </p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
              <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="text-xs font-extrabold text-accent-600">BƯỚC 01</div>
                <h3 class="mt-1 text-base font-bold text-brand-900">Tiếp nhận &amp; khảo sát</h3>
                <p class="mt-1.5 text-sm text-slate-600">Nắm thông tin hàng hóa, tuyến đường hoặc đo đạc kích thước, vị trí lắp đặt thực tế.</p>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="text-xs font-extrabold text-accent-600">BƯỚC 02</div>
                <h3 class="mt-1 text-base font-bold text-brand-900">Phương án &amp; báo giá</h3>
                <p class="mt-1.5 text-sm text-slate-600">Đề xuất loại xe, vật liệu phù hợp ngân sách cùng thời gian hoàn thành cụ thể.</p>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="text-xs font-extrabold text-accent-600">BƯỚC 03</div>
                <h3 class="mt-1 text-base font-bold text-brand-900">Vận chuyển &amp; thi công</h3>
                <p class="mt-1.5 text-sm text-slate-600">Thực hiện đúng lịch trình, đảm bảo an toàn hàng hóa, kết cấu và an toàn lao động.</p>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="text-xs font-extrabold text-accent-600">BƯỚC 04</div>
                <h3 class="mt-1 text-base font-bold text-brand-900">Nghiệm thu &amp; đồng hành</h3>
                <p class="mt-1.5 text-sm text-slate-600">Bàn giao đầy đủ hình ảnh/chứng từ và hỗ trợ bảo hành, hậu mãi sau triển khai.</p>
              </div>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div class="rounded-2xl bg-brand-900 p-7 text-white shadow-sm">
              <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Hạ tầng &amp; thiết bị</span>
              <h3 class="mt-2 text-xl font-bold">Chủ động phương tiện &amp; xưởng thi công</h3>
              <p class="mt-2 text-sm leading-relaxed text-slate-300">
                Kết hợp đội xe vận tải linh hoạt và xưởng gia công quảng cáo giúp rút ngắn thời gian chờ đợi giữa khâu giao nhận và lắp đặt.
              </p>

              <dl class="mt-6 space-y-4 border-t border-white/15 pt-6 text-sm">
                <div class="flex items-start justify-between gap-4">
                  <dt class="text-slate-300">Đội xe tải</dt>
                  <dd class="text-right font-semibold text-white">Thùng kín, mui bạt đa tải trọng</dd>
                </div>
                <div class="flex items-start justify-between gap-4">
                  <dt class="text-slate-300">Hạng mục quảng cáo</dt>
                  <dd class="text-right font-semibold text-white">Biển hiệu, chữ nổi, LED, pano</dd>
                </div>
                <div class="flex items-start justify-between gap-4">
                  <dt class="text-slate-300">Phạm vi hoạt động</dt>
                  <dd class="text-right font-semibold text-white">Hưng Yên, Hà Nội &amp; liên tỉnh</dd>
                </div>
                <div class="flex items-start justify-between gap-4">
                  <dt class="text-slate-300">Hình thức hợp tác</dt>
                  <dd class="text-right font-semibold text-white">Theo chuyến, dự án hoặc hợp đồng</dd>
                </div>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Quote Estimator & Request Form -->
    <section id="quote" class="border-t border-slate-200 bg-white py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
          <span class="text-xs font-bold uppercase tracking-wider text-accent-600">Báo giá tham khảo &amp; tư vấn</span>
          <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-brand-900 sm:text-3xl">
            Ước tính nhanh &amp; gửi yêu cầu báo giá
          </h2>
          <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base">
            Chọn dịch vụ và thông số cơ bản để xem mức dự toán tham khảo, sau đó gửi thông tin để Hoàng Phúc xác nhận chi tiết.
          </p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-12">
          <!-- Estimator -->
          <div class="rounded-2xl border border-slate-200 bg-surface p-6 sm:p-7 lg:col-span-5">
            <h3 class="text-lg font-bold text-brand-900">Công cụ ước tính nhanh</h3>
            <p class="mt-1 text-xs text-slate-500">Số liệu mang tính tham khảo sơ bộ trước khi khảo sát thực tế.</p>

            <div class="mt-5 space-y-4">
              <div>
                <label for="calc-service" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Loại dịch vụ</label>
                <select id="calc-service" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:border-brand-700 focus:outline-none">
                  <option value="transport">Vận tải hàng hóa (theo quãng đường)</option>
                  <option value="advertising">Quảng cáo (theo diện tích m²)</option>
                  <option value="combo">Trọn gói vận chuyển &amp; lắp đặt</option>
                </select>
              </div>

              <div id="calc-transport-fields" class="space-y-4">
                <div>
                  <div class="flex justify-between text-xs font-semibold text-slate-700">
                    <label for="calc-distance">Quãng đường dự kiến</label>
                    <span id="calc-distance-val" class="text-brand-800">80 km</span>
                  </div>
                  <input id="calc-distance" type="range" min="10" max="500" step="10" value="80" class="mt-2 w-full accent-brand-800" />
                </div>
                <div>
                  <label for="calc-truck" class="block text-xs font-semibold text-slate-700">Tải trọng xe ước tính</label>
                  <select id="calc-truck" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none">
                    <option value="1.25">Xe tải nhẹ (1 – 1.5 tấn)</option>
                    <option value="2.5" selected>Xe tải trung (2.5 – 3.5 tấn)</option>
                    <option value="5">Xe tải lớn (5 – 8 tấn)</option>
                  </select>
                </div>
              </div>

              <div id="calc-ads-fields" class="hidden space-y-4">
                <div>
                  <div class="flex justify-between text-xs font-semibold text-slate-700">
                    <label for="calc-area">Diện tích thi công ước tính</label>
                    <span id="calc-area-val" class="text-brand-800">12 m²</span>
                  </div>
                  <input id="calc-area" type="range" min="2" max="120" step="1" value="12" class="mt-2 w-full accent-accent-500" />
                </div>
                <div>
                  <label for="calc-sign-type" class="block text-xs font-semibold text-slate-700">Hạng mục biển / kết cấu</label>
                  <select id="calc-sign-type" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none">
                    <option value="950000">Biển bạt / khung sắt tiêu chuẩn</option>
                    <option value="1650000" selected>Ốp Alu &amp; chữ nổi mica / LED</option>
                    <option value="2400000">Hộp đèn / pano kết cấu kiên cố</option>
                  </select>
                </div>
              </div>

              <div class="rounded-xl border border-brand-900/15 bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Mức dự toán tham khảo</div>
                <div id="calc-result" class="mt-1 text-2xl font-extrabold text-brand-900">2.450.000 đ</div>
                <p id="calc-note" class="mt-1 text-xs text-slate-500">Đã gồm chi phí vận hành cơ bản; chưa bao gồm phí cầu đường đặc thù hoặc VAT.</p>
              </div>

              <button id="apply-estimate-btn" type="button" class="w-full rounded-xl border border-brand-900 bg-white px-4 py-2.5 text-sm font-semibold text-brand-900 hover:bg-brand-900 hover:text-white transition">
                Đưa mức dự toán sang form bên cạnh →
              </button>
            </div>
          </div>

          <!-- Quote Form -->
          <div class="rounded-2xl border border-slate-200 bg-surface p-6 sm:p-8 lg:col-span-7">
            <h3 class="text-lg font-bold text-brand-900">Gửi thông tin cần báo giá</h3>
            <p class="mt-1 text-xs text-slate-500">Điền thông tin liên hệ và nhu cầu, đội ngũ sẽ phản hồi qua điện thoại hoặc email.</p>

            <form id="quote-form" action="{{ route('quotes.store') }}" method="POST" class="mt-6 space-y-4">
              @csrf
              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label for="full_name" class="block text-xs font-semibold text-slate-700">Họ và tên *</label>
                  <input id="full_name" name="full_name" type="text" required placeholder="Nguyễn Văn An" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none" />
                </div>
                <div>
                  <label for="phone" class="block text-xs font-semibold text-slate-700">Số điện thoại *</label>
                  <input id="phone" name="phone" type="tel" required placeholder="09xx xxx xxx" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none" />
                </div>
              </div>

              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label for="company" class="block text-xs font-semibold text-slate-700">Công ty / Cửa hàng</label>
                  <input id="company" name="company" type="text" placeholder="Tên doanh nghiệp (nếu có)" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none" />
                </div>
                <div>
                  <label for="service_type" class="block text-xs font-semibold text-slate-700">Dịch vụ quan tâm *</label>
                  <select id="service_type" name="service_type" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none">
                    <option value="transport">Vận tải hàng hóa</option>
                    <option value="advertising">Quảng cáo</option>
                    <option value="combo">Trọn gói vận chuyển &amp; lắp đặt</option>
                  </select>
                </div>
              </div>

              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label for="route_or_scope" class="block text-xs font-semibold text-slate-700">Tuyến đường / Hạng mục thi công *</label>
                  <input id="route_or_scope" name="route_or_scope" type="text" required placeholder="VD: Mỹ Hào đi Hải Phòng hoặc biển hiệu 12m²" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none" />
                </div>
                <div>
                  <label for="email" class="block text-xs font-semibold text-slate-700">Email nhận báo giá</label>
                  <input id="email" name="email" type="email" placeholder="ten@congty.vn" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none" />
                </div>
              </div>

              <input id="estimated_cost" name="estimated_cost" type="hidden" />

              <div>
                <label for="notes" class="block text-xs font-semibold text-slate-700">Chi tiết hàng hóa, kích thước hoặc thời gian mong muốn</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Mô tả khối lượng, loại hàng, kích thước biển hiệu, địa chỉ khảo sát/giao nhận..." class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-700 focus:outline-none"></textarea>
              </div>

              <div id="quote-feedback" class="hidden rounded-xl px-4 py-3 text-sm font-medium"></div>

              <button id="quote-submit-btn" type="submit" class="inline-flex items-center justify-center rounded-xl bg-accent-500 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-accent-600 transition">
                Gửi yêu cầu báo giá
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer & Contact -->
  <footer id="contact" class="bg-brand-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
      <div class="grid gap-10 md:grid-cols-3">
        <div>
          <div class="text-base font-extrabold text-white">{{ $companyInfo['name'] }}</div>
          <p class="mt-3 text-sm leading-relaxed text-slate-400">
            Giải pháp vận tải hàng hóa và Quảng cáo thực tế, đúng lịch trình và rõ ràng chi phí cho khách hàng doanh nghiệp và hộ kinh doanh.
          </p>
        </div>

        <div>
          <div class="text-xs font-bold uppercase tracking-wider text-accent-400">Thông tin liên hệ</div>
          <ul class="mt-3 space-y-2.5 text-sm">
            <li><span class="text-slate-400">Địa chỉ:</span> {{ $companyInfo['address'] }}</li>
            <li><span class="text-slate-400">Hotline:</span> <a href="tel:{{ $companyInfo['hotline_raw'] }}" class="font-semibold text-white hover:text-accent-400">{{ $companyInfo['hotline'] }}</a></li>
            <li><span class="text-slate-400">Email:</span> <a href="mailto:{{ $companyInfo['email'] }}" class="text-white hover:text-accent-400">{{ $companyInfo['email'] }}</a></li>
          </ul>
        </div>

        <div>
          <div class="text-xs font-bold uppercase tracking-wider text-accent-400">Giờ làm việc</div>
          <p class="mt-3 text-sm leading-relaxed text-slate-400">{{ $companyInfo['hours'] }}</p>
          <a href="#quote" class="mt-4 inline-block text-sm font-semibold text-accent-400 hover:text-white transition">
            Đặt lịch khảo sát hoặc điều xe →
          </a>
        </div>
      </div>

      <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row">
        <span>© {{ date('Y') }} {{ $companyInfo['name'] }}. Bảo lưu mọi quyền.</span>
        <span>Vận tải hàng hóa · Quảng cáo</span>
      </div>
    </div>
  </footer>

  <!-- Project Detail Modal -->
  <div id="project-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-xl">
      <div class="relative h-56 bg-slate-200">
        <img id="modal-image" src="" alt="" class="h-full w-full object-cover" />
        <button id="close-modal-btn" type="button" class="absolute right-3.5 top-3.5 rounded-full bg-slate-900/75 p-2 text-white hover:bg-slate-900 transition" aria-label="Đóng cửa sổ">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <div class="p-6 sm:p-7">
        <span id="modal-category" class="inline-block rounded-full bg-brand-900/10 px-3 py-1 text-xs font-semibold text-brand-900"></span>
        <h3 id="modal-title" class="mt-3 text-xl font-extrabold text-brand-900 sm:text-2xl"></h3>
        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs font-medium text-slate-500">
          <span id="modal-client"></span>
          <span id="modal-location"></span>
          <span id="modal-duration"></span>
        </div>

        <div class="mt-5 space-y-4 text-sm leading-relaxed text-slate-700">
          <div>
            <div class="font-bold text-brand-900">Tổng quan triển khai</div>
            <p id="modal-summary" class="mt-1"></p>
          </div>
          <div>
            <div class="font-bold text-brand-900">Phạm vi công việc</div>
            <p id="modal-scope" class="mt-1"></p>
          </div>
          <div class="rounded-xl bg-surface p-4 border border-slate-200/80">
            <div class="font-bold text-brand-900">Kết quả đạt được</div>
            <p id="modal-result" class="mt-1 text-slate-800"></p>
          </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
          <button id="modal-quote-btn" type="button" class="rounded-xl bg-accent-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-accent-600 transition">
            Yêu cầu báo giá tương tự
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  (() => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Mobile nav
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    mobileBtn?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
      link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
    });

    // Project filter
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.project-card');
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        const url = new URL(window.location.href);
        if (filter === 'all') {
          url.searchParams.delete('category');
        } else {
          url.searchParams.set('category', filter);
        }
        window.history.replaceState({}, '', url);

        filterBtns.forEach((b) => {
          const active = b.dataset.filter === filter;
          b.classList.toggle('bg-brand-900', active);
          b.classList.toggle('text-white', active);
          b.classList.toggle('shadow-sm', active);
          b.classList.toggle('text-slate-600', !active);
        });

        cards.forEach((card) => {
          const match = filter === 'all' || card.dataset.category === filter;
          card.classList.toggle('hidden', !match);
        });
      });
    });

    // Project modal via Laravel endpoint /du-an/{id}
    const modal = document.getElementById('project-modal');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const modalQuoteBtn = document.getElementById('modal-quote-btn');
    let activeProjectCategory = 'transport';

    const closeModal = () => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    };

    document.querySelectorAll('.open-project-btn').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const id = btn.dataset.openProject;
        const res = await fetch(`/du-an/${id}`, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const p = await res.json();
        activeProjectCategory = p.category;

        document.getElementById('modal-image').src = p.image_url;
        document.getElementById('modal-image').alt = p.title;
        document.getElementById('modal-category').textContent = p.category_label;
        document.getElementById('modal-title').textContent = p.title;
        document.getElementById('modal-client').textContent = `Khách hàng: ${p.client}`;
        document.getElementById('modal-location').textContent = `Khu vực: ${p.location}`;
        document.getElementById('modal-duration').textContent = `Thời gian: ${p.duration}`;
        document.getElementById('modal-summary').textContent = p.summary;
        document.getElementById('modal-scope').textContent = p.scope;
        document.getElementById('modal-result').textContent = p.result;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
      });
    });

    closeModalBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });

    modalQuoteBtn?.addEventListener('click', () => {
      document.getElementById('service_type').value = activeProjectCategory;
      closeModal();
      document.getElementById('quote').scrollIntoView({ behavior: 'smooth' });
    });

    // Quick service selection
    document.querySelectorAll('.quick-service-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetService = btn.dataset.selectService;
        document.getElementById('calc-service').value = targetService;
        document.getElementById('service_type').value = targetService;
        toggleCalcFields();
        updateEstimate();
        document.getElementById('quote').scrollIntoView({ behavior: 'smooth' });
      });
    });

    // Estimator logic
    const calcService = document.getElementById('calc-service');
    const transportFields = document.getElementById('calc-transport-fields');
    const adsFields = document.getElementById('calc-ads-fields');
    const distanceInput = document.getElementById('calc-distance');
    const distanceVal = document.getElementById('calc-distance-val');
    const truckInput = document.getElementById('calc-truck');
    const areaInput = document.getElementById('calc-area');
    const areaVal = document.getElementById('calc-area-val');
    const signTypeInput = document.getElementById('calc-sign-type');
    const calcResult = document.getElementById('calc-result');
    const calcNote = document.getElementById('calc-note');
    const hiddenCostInput = document.getElementById('estimated_cost');

    let latestEstimate = 0;
    const formatVnd = (num) => new Intl.NumberFormat('vi-VN').format(Math.round(num / 10000) * 10000) + ' đ';

    const toggleCalcFields = () => {
      const mode = calcService.value;
      transportFields.classList.toggle('hidden', mode === 'advertising');
      adsFields.classList.toggle('hidden', mode === 'transport');
    };

    const updateEstimate = () => {
      const mode = calcService.value;
      const km = Number(distanceInput.value);
      const truckFactor = Number(truckInput.value);
      const m2 = Number(areaInput.value);
      const ratePerM2 = Number(signTypeInput.value);

      distanceVal.textContent = `${km} km`;
      areaVal.textContent = `${m2} m²`;

      const transportCost = (650000 + km * 14500) * (truckFactor / 2.5);
      const adsCost = m2 * ratePerM2 + 450000;

      if (mode === 'transport') {
        latestEstimate = transportCost;
        calcNote.textContent = `Tuyến ${km} km · Xe tải hệ số ${truckFactor} tấn (tham khảo).`;
      } else if (mode === 'advertising') {
        latestEstimate = adsCost;
        calcNote.textContent = `Diện tích ${m2} m² gồm gia công & lắp đặt cơ bản (tham khảo).`;
      } else {
        latestEstimate = transportCost + adsCost * 0.92;
        calcNote.textContent = `Gồm vận chuyển ${km} km và thi công ${m2} m² (tham khảo).`;
      }

      calcResult.textContent = formatVnd(latestEstimate);
    };

    [calcService, distanceInput, truckInput, areaInput, signTypeInput].forEach((el) => {
      el.addEventListener('input', () => { toggleCalcFields(); updateEstimate(); });
      el.addEventListener('change', () => { toggleCalcFields(); updateEstimate(); });
    });

    document.getElementById('apply-estimate-btn')?.addEventListener('click', () => {
      document.getElementById('service_type').value = calcService.value;
      hiddenCostInput.value = Math.round(latestEstimate);
      const notesEl = document.getElementById('notes');
      const summaryLine = `Mức ước tính tham khảo từ website: ${formatVnd(latestEstimate)}.`;
      if (!notesEl.value.includes('Mức ước tính tham khảo từ website:')) {
        notesEl.value = notesEl.value ? `${notesEl.value}\n${summaryLine}` : summaryLine;
      }
    });

    toggleCalcFields();
    updateEstimate();

    // Submit Quote Form via AJAX to Laravel
    const quoteForm = document.getElementById('quote-form');
    const quoteFeedback = document.getElementById('quote-feedback');
    const submitBtn = document.getElementById('quote-submit-btn');

    quoteForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      submitBtn.disabled = true;
      submitBtn.textContent = 'Đang gửi...';
      quoteFeedback.classList.add('hidden');

      try {
        const res = await fetch(quoteForm.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
          },
          body: new FormData(quoteForm),
        });

        const data = await res.json();
        quoteFeedback.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200', 'bg-rose-50', 'text-rose-800', 'border-rose-200');

        if (res.ok && data.ok) {
          quoteFeedback.classList.add('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200');
          quoteFeedback.textContent = data.message;
          quoteForm.reset();
        } else {
          const firstError = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Không thể gửi yêu cầu.');
          quoteFeedback.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');
          quoteFeedback.textContent = firstError;
        }
      } catch (err) {
        quoteFeedback.classList.remove('hidden');
        quoteFeedback.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');
        quoteFeedback.textContent = 'Có lỗi kết nối mạng. Vui lòng thử lại hoặc gọi trực tiếp hotline.';
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Gửi yêu cầu báo giá';
      }
    });
  })();
</script>
@endpush