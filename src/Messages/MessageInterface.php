<?php

namespace PinaNotifications\Messages;

use Pina\Http\Url;

interface MessageInterface
{
    public function getTitle(): string;

    public function getText(): string;

    public function getLink(): Url;

}