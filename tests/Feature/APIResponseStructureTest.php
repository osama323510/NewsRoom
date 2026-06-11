<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
uses(RefreshDatabase::class);

test('published articles endpoint returns structured data with pagination meta', function () {
    $user = User::factory()->create(['role' => 'writer']);
    Article::factory()->count(5)->create([
        'user_id' => $user->id,
        'status'  => 'published'
    ]);
    actingAs($user)
        ->getJson('/api/v1/pulished_articles')
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'content',
                    
                ]
            ],
            'meta' => [
                'current_page',
                'from',
                'last_page',
                
            ],
            'links' => [
                'first',
                'last',
                'prev',
                'next',
            ],
            
        ]);
});


test('endpoint find article returns article details and does not expose sensitive user data', function () {
    
    $writer = User::factory()->create([
        'name' => 'Osama Developer',
        'email' => 'osama@example.com',
        'role' => 'writer'
    ]);

    
    $article = Article::factory()->create([
        'user_id' => $writer->id,
        'title'   => 'Advanced Laravel Caching',
    ]);
    $user = User::factory()->create(['role'=>'admin']);
    actingAs($user)
        ->getJson("/api/v1/show_articles/{$article->id}")
        ->assertStatus(200)
        ->assertJsonFragment([
            'id'     => $article->id,
            'title'  => 'Advanced Laravel Caching',
            'author' => 'Osama Developer',
        ])
        ->assertJsonMissing([
            'password'          => $writer->password,
            'email'             => 'osama@example.com',
        ]);
});

