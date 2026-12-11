<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectCrudController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Project::orderBy('sort_order')->orderByDesc('id');

        if (in_array($category, ['transport', 'advertising'], true)) {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('client', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $projects = $query->paginate(10)->withQueryString();

        return view('admin.projects.index', compact('projects', 'category', 'search'));
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['category_label'] = $data['category_label'] ?: $this->defaultCategoryLabel($data['category']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image_file')) {
            $data['image_path'] = $request->file('image_file')->store('projects', 'public');
        }

        Project::create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Đã thêm dự án mới thành công.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();
        $data['category_label'] = $data['category_label'] ?: $this->defaultCategoryLabel($data['category']);
        $data['sort_order'] = $data['sort_order'] ?? $project->sort_order;

        if ($request->hasFile('image_file')) {
            if ($project->image_path && Storage::disk('public')->exists($project->image_path)) {
                Storage::disk('public')->delete($project->image_path);
            }
            $data['image_path'] = $request->file('image_file')->store('projects', 'public');
        }

        $project->update($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Đã cập nhật thông tin dự án.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        if ($project->image_path && Storage::disk('public')->exists($project->image_path)) {
            Storage::disk('public')->delete($project->image_path);
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Đã xóa dự án khỏi hệ thống.');
    }

    private function defaultCategoryLabel(string $category): string
    {
        return $category === 'advertising' ? 'Quảng cáo' : 'Vận tải hàng hóa';
    }
}