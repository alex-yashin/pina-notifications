<?php

namespace PinaNotifications\Transports;

use PinaNotifications\Messages\MessageInterface;

class StackExampleTransport implements TransportInterface
{

    protected $buffer = [];

    public function send(string $address, MessageInterface $message): bool
    {
        array_push($this->buffer, $message);
        return true;
    }

    public function pop(): ?MessageInterface
    {
        return array_pop($this->buffer);
    }
}