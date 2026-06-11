<?php

use App\Models\User;
use App\Models\Article;
use App\Models\Comment;
use App\Notifications\NewCommentNotification;
use Illuminate\Support\Facades\Notification;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;
use function Pest\Laravel\assertDatabaseHas;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);


test('reader can add a comment to a published article and it stores correctly', function () {
    Notification::fake();

    $writer = User::factory()->create(['role' => 'writer']);
    
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'status'  => 'published' 
    ]);
    
    $reader = User::factory()->create(['role' => 'admin']);

    
    actingAs($reader)
        ->postJson("/api/v1/articles/comments",[
        'comment'    => 'This is a very nice article!', 
        'user_id'    => $reader->id,
        'article_id' => $article->id, 
    ])
        ->assertStatus(201);

    assertDatabaseHas('comments', [
        'comment'          => 'This is a very nice article!',
        'user_id'          => $reader->id,
        'commentable_id'   => $article->id,
        'commentable_type' => Article::class,
    ]);

    Notification::assertSentTo(
        [$writer], 
        NewCommentNotification::class
    );

    Notification::assertNotSentTo(
        [$reader], 
        NewCommentNotification::class
    );
});

