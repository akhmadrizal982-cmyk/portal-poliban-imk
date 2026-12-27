<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProjects = StudentProject::count();
        $totalTags = Tag::count();
        $totalRelations = DB::table('project_tag')->count();

        $recentProjects = StudentProject::query()
            ->with('tags')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalProjects' => $totalProjects,
            'totalTags' => $totalTags,
            'totalRelations' => $totalRelations,
            'recentProjects' => $recentProjects,
        ]);
    }
}
