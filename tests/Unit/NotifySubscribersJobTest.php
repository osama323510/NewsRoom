<?php

use App\Jobs\SendNewArticleNotification;
use App\Services\NotificationHandler\Notify;

test('SendNewArticleNotification is constructed with the correct data and queue', function () {
    
    $authorName = 'test author';
    $articleTitle = 'Mastering Backend Architecture';

    
    $job = new SendNewArticleNotification($authorName, $articleTitle);

    
    expect($job->name)->toBe($authorName)
        
        ->and($job->title)->toBe($articleTitle)
        
        ->and($job->queue)->toBe('high');
});