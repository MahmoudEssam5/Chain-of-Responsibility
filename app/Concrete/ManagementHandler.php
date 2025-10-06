<?php

namespace App\Concrete;

use App\Abstracts\AbstractHandler;

class ManagementHandler extends AbstractHandler
{
    public function handle($ticket)
    {
        if($ticket['priority'] === 'critical' && $ticket['category'] === 'business')
        {
            return [
                "[BasicSupport] Cannot handle ". $ticket['client_name'] .", passing to next...",
                "[TechnicalSupport] Cannot handle ". $ticket['client_name'] .", passing to next...",
                "[Engineering] Cannot handle ". $ticket['client_name'] .", passing to next...",
                "[* Management] Handling CRITICAL ticket ". $ticket['client_name'] .": VIP client data breach → Status: ESCALATED"
            ];
        }

        return parent::handle($ticket);
    }
}
