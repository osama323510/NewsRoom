<?php

namespace App\Services\Article\v1;

use App\Eloquent\ArticleRepository;
use App\Models\Article;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;

class ArticlePublishService
{
    /**
     * Create a new class instance.
     */
    protected $repository;
    public function __construct(ArticleRepository $repository)
    {
        $this->repository = $repository;
    }

    public function allPublished()
    {
        return $this->repository->allPublished();

    }


}
