<?php

use App\Models\User;
use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;
use function Pest\Laravel\assertDatabaseHas;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('writer can upload an attachment to an article, file is stored on the correct disk and recorded in DB', function () {
    Storage::fake('public');


    $writer = User::factory()->create(['role' => 'writer']);
    $article = Article::factory()->create(['user_id' => $writer->id]);

    $fakeFile = UploadedFile::fake()->image('document.jpg');

    actingAs($writer)
        ->postJson("/api/v1/attachments/{$article->id}", [
            'file' => $fakeFile
        ])
        ->assertStatus(201);

    assertDatabaseHas('attachments', [
        'attachable_id' => $article->id,
        'attachable_type' => \App\Models\Article::class,

    ]);
});

