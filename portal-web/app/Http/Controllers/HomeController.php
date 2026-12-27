<?php

namespace App\Http\Controllers;

use App\Models\StudentProject;
use App\Support\SamplePortalData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Mengambil 3 proyek terbaru langsung dari database MySQL beserta tag-nya
        $projects = StudentProject::query()
            ->with('tags')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('home', [
            'news' => SamplePortalData::news(),
            'announcements' => SamplePortalData::announcements(),
            'departments' => SamplePortalData::departments(),
            'projects' => $projects,
        ]);
    }
}
