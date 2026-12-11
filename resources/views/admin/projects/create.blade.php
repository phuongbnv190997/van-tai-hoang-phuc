{{-- resources/views/admin/projects/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Thêm dự án mới — Hoàng Phúc')

@section('content')
  <h1 class="text-2xl font-extrabold text-brand-900">Thêm dự án mới</h1>
  <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @csrf
    @include('admin.projects._form', ['submitText' => 'Tạo dự án'])
  </form>
@endsection