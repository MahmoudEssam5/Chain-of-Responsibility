<?php

namespace App\Abstracts;


abstract class AbstractHandler implements Handler
{
    protected ?Handler $nextHandler = null;

    public function setNext(Handler $handler): Handler
    {
        $this->nextHandler = $handler;
        return $handler;
    }

    public function handle($ticket)
    {
        if ($this->nextHandler) {
            return $this->nextHandler->handle($ticket);
        }

        return null;
    }
}
