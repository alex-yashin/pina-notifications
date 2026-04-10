<?php

namespace PinaNotifications\Recipients;

use PinaNotifications\Messages\MessageInterface;

interface RecipientInterface
{
    public function notify(MessageInterface $message): bool;
}