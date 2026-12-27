<?php

namespace App\Http\Controllers;

use App\Support\SamplePortalData;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('announcements.index', [
            'announcements' => SamplePortalData::announcements(),
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = SamplePortalData::findAnnouncementBySlug($slug);
        abort_if(! $announcement, 404);

        return view('announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
