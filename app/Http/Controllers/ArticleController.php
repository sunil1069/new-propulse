<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ImageService;
use App\Models\Article;
use App\Models\PropertyType;
class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
		$imageService = new ImageService;
		$search = request('search');
		$query = Article::with('propertyType')->latest()
		->when($search, function ($query, $search) {
			$query->where(function ($q) use ($search) {
				$q->where('title', 'like', "%{$search}%");
			});
		});
		
        $articles = $query->paginate(10);
		
        $articlesCount = Article::count();
		return view('articles.index', compact('articles','articlesCount','imageService'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
		$propertyTypes = PropertyType::get();
        return view('articles.add',compact('propertyTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
			'title' => 'required|string',
			'category' => 'required|string',
			
			'thumbnail' => 'nullable|image|max:2048',
			'image' => 'nullable|image|max:4096',
			'content' => 'required',
			
		]);
		$imageService = new ImageService;
		if ($request->hasFile('thumbnail')) {
			
			$imagePath = $imageService->uploadImage($request->file('thumbnail'), 'articles');
			$validated['thumbnail'] = $imagePath;
		}
		if ($request->hasFile('image')) {
			
			$imagePath = $imageService->uploadImage($request->file('image'), 'articles');
			$validated['image'] = $imagePath;
		}
		$validated['status'] = 'draft';
		 Article::create($validated);

		return redirect()->route('articles.index')->with('success', 'Article added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
		$article = Article::where('id',$id)->first();
		$imageService = new ImageService;
		$propertyTypes = PropertyType::get();
		return view('articles.edit', compact('article','imageService','propertyTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
		$article = Article::where('id',$id)->first();
		$validated = $request->validate([
			'title' => 'required|string',
			'category' => 'required|string',
			
			'thumbnail' => 'nullable|image|max:2048',
			'image' => 'nullable|image|max:4096',
			'content' => 'required',
			
		]);
		$imageService = new ImageService;
		if ($request->hasFile('thumbnail')) {
			if ($article->thumbnail) {
				$imageService->deleteImage($article->thumbnail);
			}
			
			$imagePath = $imageService->uploadImage($request->file('thumbnail'), 'articles');
			$validated['thumbnail'] = $imagePath;
		}
		if ($request->hasFile('image')) {
			if ($article->image) {
				$imageService->deleteImage($article->image);
			}
			$imagePath = $imageService->uploadImage($request->file('image'), 'articles');
			$validated['image'] = $imagePath;
		}
		 $article->update($validated);

		return redirect()->route('articles.index')->with('success', 'Article update successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::where('id',$id)->first();
		$imageService = new ImageService;
		if ($article->thumbnail) {
				$imageService->deleteImage($article->thumbnail);
			}
			if ($article->image) {
				$imageService->deleteImage($article->image);
			}
		$article->delete();
		return response()->json(['status' =>'success', 'message' =>'Article deleted successfully!']);
    }
	public function publish(Request $request){
		$id = $request->id;
		
		$property = Article::where('id',$id)->first();
		$property->status = $request->value;
		$property->published_date = $request->value == 'published' ? date('Y-m-d') : null;
		$property->save();
		return response()->json(['status' =>'success', 'message' =>'Property publish successfully']);
	}
	public function deleteArticleImage(Request $request)
	{
		$article = Article::where('id',$request->id)->first();
		
		if ($article->image) {
				$imageService = new ImageService;
				$imageService->deleteImage($article->image);
			}
		$article->image = null;
		$article->save();
		return response()->json(['status' =>'success','message' => 'Image deleted successfully']);
	}
	public function deleteArticleThumbnail(Request $request)
	{
		$article = Article::where('id',$request->id)->first();
		
		if ($article->thumbnail) {
				$imageService = new ImageService;
				$imageService->deleteImage($article->thumbnail);
			}
		$article->thumbnail = null;
		$article->save();
		return response()->json(['status' =>'success','message' => 'Thumbnail deleted successfully']);
	}
}
