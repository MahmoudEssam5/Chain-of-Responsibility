<?php

namespace App\Concrete;

use App\Abstracts\AbstractHandler;

class NotFoundHandler extends AbstractHandler
{

    public function handle($ticket)
    {
            return [
                "Ticket ".$ticket['client_name']." reached end of chain unhandled"
            ];
    }

}
