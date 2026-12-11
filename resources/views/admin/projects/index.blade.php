@extends('layouts.admin')

@section('title', 'Quản lý dự án — Hoàng Phúc')

@section('content')
  <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
      <h1 class="text-2xl font-extrabold text-brand-900">Danh sách dự án</h1>
      <p class="text-sm text-slate-500">Quản lý hồ sơ dự án vận tải và Quảng cáo hiển thị trên website.</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center justify-center rounded-xl bg-accent-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-accent-600">
      + Thêm dự án
    </a>
  </div>

  <form method="GET" action="{{ route('admin.projects.index') }}" class="mt-6 flex flex-wrap gap-3 rounded-2xl border border-slate-200 bg-white p-4">
    <input type="text" name="q" value="{{ $search }}" placeholder="Tìm theo tên dự án, khách hàng, khu vực..." class="flex-1 min-w-[220px] rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-800 focus:outline-none" />
    <select name="category" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-800 focus:outline-none">
      <option value="all" {{ $category === 'all' ? 'selected' : '' }}>Tất cả mảng</option>
      <option value="transport" {{ $category === 'transport' ? 'selected' : '' }}>Vận tải</option>
      <option value="advertising" {{ $category === 'advertising' ? 'selected' : '' }}>Quảng cáo</option>
    </select>
    <button type="submit" class="rounded-xl bg-brand-900 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
      Lọc
    </button>
  </form>

  <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
          <tr>
            <th class="px-4 py-3.5">Thứ tự</th>
            <th class="px-4 py-3.5">Dự án</th>
            <th class="px-4 py-3.5">Nhóm</th>
            <th class="px-4 py-3.5">Khách hàng &amp; Khu vực</th>
            <th class="px-4 py-3.5 text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
          @forelse ($projects as $project)
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3.5 font-semibold text-slate-600">{{ $project->sort_order }}</td>
              <td class="px-4 py-3.5">
                <div class="flex items-center gap-3">
                  <img src="{{ $project->display_image }}" alt="{{ $project->title }}" class="h-12 w-16 rounded-lg object-cover bg-slate-100 shrink-0" />
                  <div>
                    <div class="font-bold text-brand-900">{{ $project->title }}</div>
                    <div class="text-xs text-slate-500">{{ $project->duration }}</div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3.5">
                <span class="rounded-full bg-brand-900/10 px-2.5 py-1 text-xs font-semibold text-brand-900">
                  {{ $project->category_label }}
                </span>
              </td>
              <td class="px-4 py-3.5 text-slate-600">
                <div class="font-medium text-slate-800">{{ $project->client }}</div>
                <div class="text-xs text-slate-500">{{ $project->location }}</div>
              </td>
              <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <a href="{{ route('admin.projects.edit', $project) }}" class="inline-block rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                  Sửa
                </a>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa dự án này?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="ml-1.5 rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                    Xóa
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-4 py-8 text-center text-slate-500">Chưa có dự án nào phù hợp.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-5">
    {{ $projects->links() }}
  </div>
@endsection