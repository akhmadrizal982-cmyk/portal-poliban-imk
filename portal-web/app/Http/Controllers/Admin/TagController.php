<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $tags = Tag::query()
            ->withCount('studentProjects')
            ->when($query !== '', function ($q) use ($query) {
                $operator = $q->getConnection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
                $q->where('name', $operator, "%{$query}%");
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.tags.index', [
            'tags' => $tags,
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('admin.tags.create');
    }

    public function store(TagRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $slug = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : Tag::generateUniqueSlug($data['name']);

        $tag = Tag::create([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', "Tag \"{$tag->name}\" berhasil ditambahkan.");
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.edit', [
            'tag' => $tag,
        ]);
    }

    public function update(TagRequest $request, Tag $tag): RedirectResponse
    {
        $data = $request->validated();
        $slug = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : Tag::generateUniqueSlug($data['name'], $tag->id);

        $tag->update([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', "Tag \"{$tag->name}\" berhasil diperbarui.");
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $name = $tag->name;
        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', "Tag \"{$name}\" berhasil dihapus.");
    }
}
