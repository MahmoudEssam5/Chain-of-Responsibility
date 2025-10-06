<?php

namespace App\Concrete;

use App\Abstracts\AbstractHandler;

class EngineeringHandler extends AbstractHandler
{
    public function handle($ticket)
    {
        if($ticket['priority'] === 'high' && in_array($ticket['category'], ['bug', 'technical']))
        {
            return [
                "[BasicSupport] Cannot handle ". $ticket['client_name'] .", passing to next...",
                "[TechnicalSupport] Cannot handle ". $ticket['client_name'] .", passing to next...",
                "[* Engineering] Handling ticket ". $ticket['client_name'] .": App crashes on login → Status: RESOLVED"
            ];
        }

        return parent::handle($ticket);
    }

}

