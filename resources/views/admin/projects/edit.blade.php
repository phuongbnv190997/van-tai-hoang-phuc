{{-- resources/views/admin/projects/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Chỉnh sửa dự án — Hoàng Phúc')

@section('content')
  <h1 class="text-2xl font-extrabold text-brand-900">Chỉnh sửa: {{ $project->title }}</h1>
  <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @csrf
    @method('PUT')
    @include('admin.projects._form', ['project' => $project, 'submitText' => 'Cập nhật dự án'])
  </form>
@endsection