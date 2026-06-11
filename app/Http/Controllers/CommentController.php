<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Services\Command\CommandService;
class CommentController extends Controller
{

    public function addComment(Request $request, CommandService $commandService)
    {
        $data = [
            'comment'          => $request->input('comment'), 
            'user_id'          => $request->input('user_id'),
            'commentable_id'   => $request->input('article_id'),
            'commentable_type' => Article::class,
        ];
        return $commandService->addcomment($data);
    }
}
