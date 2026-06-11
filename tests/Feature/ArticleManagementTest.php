<?php

use App\Models\Article;
use App\Models\User;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertSoftDeleted;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\deleteJson;
use Illuminate\Support\Str;


uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);


test('unauthenticated user cannot see articles list and receives 401', function () {
    getJson('/api/v1/pulished_articles')
        ->assertStatus(401);
});


test('authenticated user can see articles list and receives 200', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->getJson('/api/v1/pulished_articles')
        ->assertStatus(200);
});

test('only writer can create an article, reader receives 403', function () {
    
    $reader = User::factory()->create(['role' => 'admin']);
    
    actingAs($reader)
        ->postJson('/api/v1/create_articles', [
            'title' => 'Test Title',
            'content' => 'Praesentium quia omnis et 
                        tempore ducimus voluptas provident. Et ipsum expedita molestias 
                        provident id culpa. Et aut quo aut autem officia qui velit.
                        In sit non et dolor aliquid. Qui ea et provident velit. Harum quia mollitia quos provident corporis molestiae.'
        ])
        ->assertStatus(403);
});

test('writer can create an article and receives 201', function () {
    $writer = User::factory()->create(['role' => 'writer']);

    actingAs($writer)
        ->postJson('/api/v1/create_articles', [
            'title' => 'Test Title',
            'content' => Str::random(200)
        ])
        ->assertStatus(201);
});



test('writer cannot create an article without title or body and receives 422', function () {
    $writer = User::factory()->create(['role' => 'writer']);

    actingAs($writer)
        ->postJson('/api/v1/create_articles', [
            'title' => '', 
            'content' => ''
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'content']);
});



test('article is stored correctly in the database when created by a writer', function () {
    $writer = User::factory()->create(['role' => 'writer']);
    
    actingAs($writer)
        ->postJson('/api/v1/create_articles',
        [
        'title' => 'My Awesome Article',
        'content' => Str::random(200)
        ])
        ->assertStatus(201);


    assertDatabaseHas('articles', [
        'title' => 'My Awesome Article',
        'user_id' => $writer->id 
    ]);
});


test('only admin can delete an article and it must be soft deleted', function () {
    $owner = User::factory()->create(['role' => 'writer']);
    $admin = User::factory()->create(['role' => 'admin']);
    $nonAdmin = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create([
        'user_id' => $owner->id,
    ]);

    actingAs($nonAdmin)
        ->deleteJson("/api/v1/delete_articles/{$article->id}")
        ->assertStatus(403);


    actingAs($admin)
        ->deleteJson("/api/v1/delete_articles/{$article->id}")
        ->assertStatus(200);

    assertSoftDeleted('articles', [
        'id' => $article->id
    ]);
});

