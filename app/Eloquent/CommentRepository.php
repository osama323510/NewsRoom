<?php

namespace App\Eloquent;

use App\Models\Comment;
use  App\contract\CommentRepositoryInterface;

class CommentRepository    implements CommentRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }


    public function create($data)
    {
        $comment = Comment::create([
            'comment'          => $data['comment'],
            'user_id'          => $data['user_id'],
            'commentable_id'   => $data['commentable_id'],
            'commentable_type' => $data['commentable_type'],
        ]);
        return $comment;
    }
}
