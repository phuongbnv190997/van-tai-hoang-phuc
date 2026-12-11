{{-- resources/views/admin/projects/_form.blade.php --}}
@php($p = $project ?? null)

<div class="grid gap-5 md:grid-cols-2">
  <div class="md:col-span-2">
    <label for="title" class="block text-xs font-bold uppercase text-slate-600">Tên dự án *</label>
    <input id="title" name="title" type="text" required value="{{ old('title', $p?->title) }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none" />
  </div>

  <div>
    <label for="category" class="block text-xs font-bold uppercase text-slate-600">Nhóm dịch vụ *</label>
    <select id="category" name="category" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none">
      <option value="transport" {{ old('category', $p?->category) === 'transport' ? 'selected' : '' }}>Vận tải (transport)</option>
      <option value="advertising" {{ old('category', $p?->category) === 'advertising' ? 'selected' : '' }}>Quảng cáo (advertising)</option>
    </select>
  </div>

  <div>
    <label for="category_label" class="block text-xs font-bold uppercase text-slate-600">Nhãn hiển thị</label>
    <input id="category_label" name="category_label" type="text" value="{{ old('category_label', $p?->category_label) }}" placeholder="VD: Vận tải hàng hóa / Quảng cáo" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none" />
  </div>

  <div>
    <label for="client" class="block text-xs font-bold uppercase text-slate-600">Khách hàng *</label>
    <input id="client" name="client" type="text" required value="{{ old('client', $p?->client) }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none" />
  </div>

  <div>
    <label for="location" class="block text-xs font-bold uppercase text-slate-600">Khu vực triển khai *</label>
    <input id="location" name="location" type="text" required value="{{ old('location', $p?->location) }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none" />
  </div>

  <div>
    <label for="duration" class="block text-xs font-bold uppercase text-slate-600">Thời gian thực hiện *</label>
    <input id="duration" name="duration" type="text" required value="{{ old('duration', $p?->duration) }}" placeholder="VD: 10 ngày thi công / Hợp đồng 6 tháng" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none" />
  </div>

  <div>
    <label for="sort_order" class="block text-xs font-bold uppercase text-slate-600">Thứ tự ưu tiên</label>
    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $p?->sort_order ?? 0) }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none" />
  </div>

  <div>
    <label for="image_file" class="block text-xs font-bold uppercase text-slate-600">Tải ảnh lên (JPG, PNG, WEBP)</label>
    <input id="image_file" name="image_file" type="file" accept="image/*" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm" />
  </div>

  <div>
    <label for="image_url" class="block text-xs font-bold uppercase text-slate-600">Hoặc URL ảnh dự phòng</label>
    <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $p?->image_url) }}" placeholder="https://..." class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none" />
  </div>

  <div class="md:col-span-2">
    <label for="summary" class="block text-xs font-bold uppercase text-slate-600">Tóm tắt dự án *</label>
    <textarea id="summary" name="summary" rows="2" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none">{{ old('summary', $p?->summary) }}</textarea>
  </div>

  <div class="md:col-span-2">
    <label for="scope" class="block text-xs font-bold uppercase text-slate-600">Phạm vi công việc *</label>
    <textarea id="scope" name="scope" rows="2" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none">{{ old('scope', $p?->scope) }}</textarea>
  </div>

  <div class="md:col-span-2">
    <label for="result" class="block text-xs font-bold uppercase text-slate-600">Kết quả đạt được *</label>
    <textarea id="result" name="result" rows="2" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-800 focus:outline-none">{{ old('result', $p?->result) }}</textarea>
  </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
  <a href="{{ route('admin.projects.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
    Hủy
  </a>
  <button type="submit" class="rounded-xl bg-accent-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-accent-600">
    {{ $submitText ?? 'Lưu dự án' }}
  </button>
</div>