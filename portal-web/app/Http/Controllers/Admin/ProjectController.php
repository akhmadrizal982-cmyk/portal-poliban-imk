<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentProjectRequest;
use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $projects = StudentProject::query()
            ->with('tags')
            ->search($query)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StudentProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $slug = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : StudentProject::generateUniqueSlug($data['title']);

        $thumbnail = $data['thumbnail'] ?? null;
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('thumbnails', 'public');
            $thumbnail = 'storage/' . $path;
        }

        $project = StudentProject::create([
            'title' => $data['title'],
            'slug' => $slug,
            'student_name' => $data['student_name'],
            'description' => $data['description'],
            'thumbnail' => $thumbnail,
            'project_url' => $data['project_url'] ?? null,
        ]);

        $project->tags()->sync($data['tags']);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', "Proyek \"{$project->title}\" berhasil ditambahkan.");
    }

    public function edit(StudentProject $project): View
    {
        $project->load('tags');

        return view('admin.projects.edit', [
            'project' => $project,
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function update(StudentProjectRequest $request, StudentProject $project): RedirectResponse
    {
        $data = $request->validated();
        $slug = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : StudentProject::generateUniqueSlug($data['title'], $project->id);

        $thumbnail = $data['thumbnail'] ?? $project->thumbnail;
        if ($request->hasFile('thumbnail_file')) {
            $this->deleteStoredThumbnail($project->thumbnail);
            $path = $request->file('thumbnail_file')->store('thumbnails', 'public');
            $thumbnail = 'storage/' . $path;
        }

        $project->update([
            'title' => $data['title'],
            'slug' => $slug,
            'student_name' => $data['student_name'],
            'description' => $data['description'],
            'thumbnail' => $thumbnail,
            'project_url' => $data['project_url'] ?? null,
        ]);

        $project->tags()->sync($data['tags']);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', "Proyek \"{$project->title}\" berhasil diperbarui.");
    }

    public function destroy(StudentProject $project): RedirectResponse
    {
        $title = $project->title;
        $this->deleteStoredThumbnail($project->thumbnail);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', "Proyek \"{$title}\" berhasil dihapus.");
    }

    private function deleteStoredThumbnail(?string $thumbnail): void
    {
        if ($thumbnail && str_starts_with($thumbnail, 'storage/')) {
            Storage::disk('public')->delete(Str::after($thumbnail, 'storage/'));
        }
    }
}
