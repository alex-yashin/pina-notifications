<?php

namespace PinaNotifications\Recipients;

use PinaNotifications\Messages\MessageInterface;
use PinaNotifications\Transports\TransportRegistry;

class EmailRecipient implements RecipientInterface
{
    protected $email = '';

    public function __construct(string $email)
    {
        $this->email = $email;
    }

    public function notify(MessageInterface $message): bool
    {
        return TransportRegistry::get('email')->send($this->email, $message);
    }

}