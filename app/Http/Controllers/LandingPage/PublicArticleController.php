<?php

namespace App\Http\Controllers\LandingPage;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Services\ImageService;
class PublicArticleController extends Controller
{
    

    public function index()
    {
		$imageService = new ImageService;
		$articles = Article::where('status','published')->latest()->paginate(10); 
		$seo = [
			'title'         => 'Property News & Insights | Real Estate Articles - PropPulse',
			'description'   => 'Stay informed with the latest property news, real estate trends, and expert advice from PropPulse. Explore articles on buying, selling, investing, and more.',
		];
		return view('landing-pages.news-and-articles', compact('articles','imageService','seo'));
    }
	public function show($id)
    {
		$imageService = new ImageService;
		$article = Article::where('id',$id)->first(); 
		$next = Article::where('created_at', '>', $article->created_at)->orderBy('created_at')->first();
		$previous = Article::where('created_at', '<', $article->created_at)->orderBy('created_at', 'desc')->first();
		$seo = [
			'title'         => "$article->title | PropPulse Real Estate Blog",
			'description'   => 'Stay informed with the latest property news, real estate trends, and expert advice from PropPulse. Explore articles on buying, selling, investing, and more.',
		];
		return view('landing-pages.news-details', compact('article','imageService','next','previous','seo'));
    }

    
}

