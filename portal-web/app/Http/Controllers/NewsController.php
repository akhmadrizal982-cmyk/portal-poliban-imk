<?php

namespace App\Http\Controllers;

use App\Support\SamplePortalData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $news = collect(SamplePortalData::news());

        if ($query !== '') {
            $news = $news->filter(
                fn (array $item) => SamplePortalData::slugMatchesQuery($item['title'], $query)
                    || SamplePortalData::slugMatchesQuery($item['excerpt'], $query)
                    || SamplePortalData::slugMatchesQuery($item['category'], $query)
            );
        }

        return view('news.index', [
            'news' => $news->values()->all(),
            'query' => $query,
        ]);
    }

    public function show(string $slug): View
    {
        $article = SamplePortalData::findNewsBySlug($slug);
        abort_if(! $article, 404);

        return view('news.show', [
            'article' => $article,
        ]);
    }
}
