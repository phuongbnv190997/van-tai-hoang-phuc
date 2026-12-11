@extends('layouts.admin')

@section('title', 'Quản lý yêu cầu báo giá — Hoàng Phúc')

@section('content')
  <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
      <h1 class="text-2xl font-extrabold text-brand-900">Yêu cầu báo giá</h1>
      <p class="text-sm text-slate-500">Theo dõi và cập nhật trạng thái xử lý các yêu cầu từ khách hàng.</p>
    </div>

    <form method="GET" action="{{ route('admin.quotes.index') }}" class="flex items-center gap-2">
      <select name="status" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
        @foreach ($statusLabels as $key => $label)
          <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </select>
      <button type="submit" class="rounded-xl bg-brand-900 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
        Lọc
      </button>
    </form>
  </div>

  <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
          <tr>
            <th class="px-4 py-3.5">Khách hàng</th>
            <th class="px-4 py-3.5">Dịch vụ &amp; Tuyến/Hạng mục</th>
            <th class="px-4 py-3.5">Ước tính</th>
            <th class="px-4 py-3.5">Trạng thái</th>
            <th class="px-4 py-3.5 text-right">Xóa</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
          @forelse ($quotes as $quote)
            <tr class="align-top hover:bg-slate-50/70">
              <td class="px-4 py-3.5">
                <div class="font-bold text-brand-900">{{ $quote->full_name }}</div>
                <div class="text-xs text-slate-700">{{ $quote->phone }} @if($quote->email) · {{ $quote->email }} @endif</div>
                @if ($quote->company)
                  <div class="text-xs text-slate-500">{{ $quote->company }}</div>
                @endif
              </td>
              <td class="px-4 py-3.5">
                <div class="font-semibold text-slate-800">{{ $quote->service_label }} — {{ $quote->route_or_scope }}</div>
                @if ($quote->notes)
                  <p class="mt-1 max-w-md whitespace-pre-line text-xs text-slate-500">{{ $quote->notes }}</p>
                @endif
              </td>
              <td class="px-4 py-3.5 font-semibold text-brand-900 whitespace-nowrap">
                {{ $quote->estimated_cost ? number_format((float) $quote->estimated_cost, 0, ',', '.') . ' đ' : '—' }}
              </td>
              <td class="px-4 py-3.5 whitespace-nowrap">
                <form action="{{ route('admin.quotes.update', $quote) }}" method="POST" class="flex items-center gap-1.5">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium">
                    @foreach ($statusLabels as $key => $label)
                      <option value="{{ $key }}" {{ $quote->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                  </select>
                  <button type="submit" class="rounded-lg bg-brand-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-800">
                    Lưu
                  </button>
                </form>
              </td>
              <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <form action="{{ route('admin.quotes.destroy', $quote) }}" method="POST" onsubmit="return confirm('Xóa yêu cầu báo giá này?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                    Xóa
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-4 py-8 text-center text-slate-500">Chưa có yêu cầu báo giá nào.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-5">
    {{ $quotes->links() }}
  </div>
@endsection