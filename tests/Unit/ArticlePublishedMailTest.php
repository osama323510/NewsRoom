<?php

use App\Models\User;
use App\Notifications\ArticlePublishedMailNotification;

test('ArticlePublishedMailNotification is constructed with correct subject and mail content', function () {
    
    $writer = new User([
        'name'  => 'Osama',
        'email' => 'osama@newsroom.com'
    ]);

    $messageText = "New article 'Laravel Unit Testing' created by Osama.";

    $notification = new ArticlePublishedMailNotification($messageText);

    $mailMessage = $notification->toMail($writer);


    expect($mailMessage->subject)->toBe('the article in published');
    


    expect($mailMessage->introLines)->toContain($messageText);
});
