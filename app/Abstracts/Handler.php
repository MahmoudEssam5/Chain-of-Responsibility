<?php

namespace App\Abstracts;

interface Handler
{
    public function setNext(Handler $handler);
    public function handle($ticket);

}
