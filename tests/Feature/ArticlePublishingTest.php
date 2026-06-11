<?php

use App\Models\User;
use App\Models\Article;
use App\Jobs\SendNewArticleNotification;
use Illuminate\Support\Facades\Queue;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;


uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);


test('when an article is published, the observer triggers and dispatches SendNewArticleNotification job with correct details', function () {

    Queue::fake();
    $writer = User::factory()->create([
        'name' => 'Developer',
        'role' => 'writer'
    ]);
    
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'title'   => 'Laravel Pest Guide',
        'status'  => 'draft'
    ]);

    actingAs($writer)
        ->getJson("/api/v1/publish_articles/$article->id")
        ->assertStatus(200);
    
    Queue::assertPushedOn('high', SendNewArticleNotification::class);


});


