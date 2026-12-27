<?php

namespace App\Http\Controllers;

use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Menampilkan daftar portofolio proyek mahasiswa dari database
     * lengkap dengan pencarian judul, filter multi-tag, pengurutan, dan pagination.
     */
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'latest');
        $selectedTags = collect((array) $request->query('tags', []))
            ->map(fn ($tag) => trim((string) $tag))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $projectsQuery = StudentProject::query()->with('tags');

        // Pencarian berdasarkan judul proyek (kompatibel MySQL LIKE & PostgreSQL ILIKE)
        if ($query !== '') {
            $operator = DB::connection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
            $projectsQuery->where('title', $operator, "%{$query}%");
        }

        // Filter proyek berdasarkan satu atau beberapa tag sekaligus
        if (count($selectedTags) > 0) {
            $projectsQuery->withAllTagSlugs($selectedTags);
        }

        match ($sort) {
            'title' => $projectsQuery->orderBy('title'),
            'oldest' => $projectsQuery->orderBy('id'),
            default => $projectsQuery->orderByDesc('id'),
        };

        $projects = $projectsQuery->paginate(6)->withQueryString();

        $allTags = Tag::query()
            ->withCount('studentProjects')
            ->orderBy('name')
            ->get();

        return view('portfolio.index', [
            'projects' => $projects,
            'allTags' => $allTags,
            'query' => $query,
            'selectedTags' => $selectedTags,
            'sort' => $sort,
        ]);
    }

    /**
     * Menampilkan detail lengkap satu proyek mahasiswa beserta proyek terkait.
     */
    public function show(string $slug): View
    {
        $project = StudentProject::query()
            ->with('tags')
            ->where('slug', $slug)
            ->firstOrFail();

        $tagIds = $project->tags->pluck('id')->all();

        $relatedProjects = StudentProject::query()
            ->with('tags')
            ->where('id', '!=', $project->id)
            ->when(count($tagIds) > 0, function ($q) use ($tagIds) {
                $q->whereHas('tags', fn ($tagQuery) => $tagQuery->whereIn('tags.id', $tagIds));
            })
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('portfolio.show', [
            'project' => $project,
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
