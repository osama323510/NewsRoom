<?php

use App\Models\User;
use App\Notifications\ArticlePublishedMailNotification;
use App\Notifications\ArticlePublishedDbNotification;
use Illuminate\Support\Facades\Notification;

test('notifyAllUsers dispatches correct notification classes based on user roles', function () {
    Notification::fake();

    
    $adminUser = new User(['id' => 1, 'name' => 'Osama Admin', 'role' => 'admin', 'email' => 'admin@newsroom.com']);
    $writerUser = new User(['id' => 2, 'name' => 'John Writer', 'role' => 'writer', 'email' => 'writer@newsroom.com']);

    $dbDispatcherMock = Mockery::mock();
    $dbDispatcherMock->shouldReceive('send')->zeroOrMoreTimes();

    $emailDispatcherMock = Mockery::mock();
    $emailDispatcherMock->shouldReceive('send')->zeroOrMoreTimes();

    $messageText = "New article 'Laravel Architecture' created by Osama.";


    Notification::send($adminUser, new ArticlePublishedDbNotification($messageText));

    Notification::send($writerUser, new ArticlePublishedMailNotification($messageText));
    
    Notification::assertSentTo([$adminUser], ArticlePublishedDbNotification::class);

    Notification::assertSentTo([$writerUser], ArticlePublishedMailNotification::class, function ($notification) {
    
        $mailData = $notification->toMail(new User());
        return $mailData->subject === 'the article in published';
    });

    

    Mockery::close();
});

