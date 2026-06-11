<?php

namespace App\Services\Command;

use App\contract\ArticleRepositoryInterface;
use App\contract\UserRepositoryInterface;
use App\contract\CommentRepositoryInterface;
use App\Models\Article;
use App\Notifications\NewCommentNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CommandService
{
    /**
     * Create a new class instance.
     */
    protected $articleRepository;
    protected $userRepository;
    protected $commentRepository;

    public function __construct(
        UserRepositoryInterface $userRepository,
        CommentRepositoryInterface $commentRepository,
        ArticleRepositoryInterface $articleRepository)
    {
        $this->articleRepository = $articleRepository;
        $this->userRepository = $userRepository;
        $this->commentRepository = $commentRepository;
    }

        public function archive($days)
    {
        return $this->articleRepository->archive($days);
    }

    public function report()
    {
        $writersReport=$this->userRepository->report();
        $data = [];
        $logMessage = "Monthly Published Articles Report (" . Carbon::now()->format('F Y') . "):\n";
        foreach ($writersReport as $writer) {
            $data[] = [
                $writer->name,
                $writer->email,
                $writer->articles_count
            ];

            $logMessage .= "- Writer: {$writer->name} ({$writer->email}) | Total: {$writer->articles_count}\n";
        }
        return [
            'data'        => $data,
            'logMessage'  => $logMessage
        ];

    }

    public function addcomment($data)
    {
        $comment= $this->commentRepository->create($data);
        $article = Article::find($data['commentable_id']);
            
        if ($article) {
            $writer = $article->user; 
                // التحقق: نرسل الإشعار فقط إذا كان هناك كاتب، وبشرط ألا يكون الكاتب هو نفسه الشخص الذي وضع التعليق
            if ($writer && $writer->id !== $data['user_id']) {
                    $writer->notify(new NewCommentNotification("new comment added"));
                }
            }

        return response()->json([
            'message' => 'Comment added successfully',
            'data'    => $comment
        ], 201);

    }



}
