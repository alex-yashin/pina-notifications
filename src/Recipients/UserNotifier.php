<?php

namespace PinaNotifications\Recipients;

use PinaNotifications\Messages\MessageInterface;

class UserNotifier
{
    public function notify($userId, MessageInterface $message): bool
    {
        $recipient = new UserRecipient($userId);
        return $recipient->notify($message);
    }
}