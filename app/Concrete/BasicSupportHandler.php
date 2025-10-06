<?php

namespace App\Concrete;

use App\Abstracts\AbstractHandler;
use App\Models\Tickets;

class BasicSupportHandler extends AbstractHandler
{

    public function handle($ticket)
    {
        if($ticket['priority'] === 'low' && $ticket['category'] === 'account')
        {
            return [
                "[* BasicSupport] Handling ticket ". $ticket['client_name'] .": Forgot password → Status: RESOLVED"
            ];
        }

        return parent::handle($ticket);
    }

}
