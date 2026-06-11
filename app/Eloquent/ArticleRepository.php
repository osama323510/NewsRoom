<?php

namespace App\Eloquent;
use App\Models\Article;
use Illuminate\Support\Collection;
use App\contract\ArticleRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleRepository implements ArticleRepositoryInterface
{
    public function __construct()
    {
        
    }

    public function allPublished(): LengthAwarePaginator
    {
        return Article::where('status', 'published')
        ->with('user') 
        ->withCount('comments') 
        ->with('tags')
        ->latest()
        ->paginate(10);
    }

    public function find(int $id): ?Article
    {
        return Article::where('id', $id)
        ->with('user') 
        ->with('comments') 
        ->first();
    }
    

    public function create($data)
    {
        return Article::create($data);
    }

    public function update($id, array $data): Article
    {
        $article = $this->find($id);
        $article->update($data);
        return $article;
    }

    public function delete(int $id): bool
    {
        return $this->find($id)->delete();
    }
    


    public function publish(Article $article)
    {
        $article->status = 'published';
        $article->save(); // هنا سيعمل الـ getOriginal والـ wasChanged بنسبة 100%
        return $article;
    }

    public function exist($id)
    {
        return Article::find($id);
    }

    public function archive($days)
    {
        $targetDate = Carbon::now()->subDays($days);
        return Article::where('status','draft')
            ->where('created_at', '<', $targetDate)
            ->update(['status' => 'archived']);

    }


    

    
}

