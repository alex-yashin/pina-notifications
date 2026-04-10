<?php

namespace PinaNotifications\Recipients;

use PinaNotifications\Messages\MessageInterface;
use PinaNotifications\Transports\TransportRegistry;

class PhoneRecipient implements RecipientInterface
{
    protected $phone = '';

    public function __construct(string $phone)
    {
        $this->phone = $phone;
    }

     public function notify(MessageInterface $message): bool
     {
         return TransportRegistry::get('phone')->send($this->phone, $message);
     }
}