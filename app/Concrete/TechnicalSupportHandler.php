<?php

namespace App\Concrete;

use App\Abstracts\AbstractHandler;

class TechnicalSupportHandler extends AbstractHandler
{
    public function handle($ticket)
    {
        if(    in_array($ticket['priority'], ['low', 'medium']) &&
            in_array($ticket['category'], ['bug', 'technical'])
        )
        {
            return [
                "[BasicSupport] Cannot handle ". $ticket['client_name'] .", passing to next...",
                "[* TechnicalSupport] Cannot handle ". $ticket['client_name'] .", passing to next...",
                "[Engineering] Handling ticket ". $ticket['client_name'] .": App crashes on login → Status: RESOLVED"
            ];
        }

        return parent::handle($ticket);
    }

}

