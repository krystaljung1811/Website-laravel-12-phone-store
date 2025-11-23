<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ShopNews;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = ShopNews::published()->with('user')->latest()->paginate(10);
        return view('frontend.news.index', compact('news'));
    }

    public function show(ShopNews $news)
    {
        if ($news->status !== 'published') abort(404);
        $news->load('user');
        return view('frontend.news.show', compact('news'));
    }
}
