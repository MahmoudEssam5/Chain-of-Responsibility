<?php

namespace App\Http\Controllers;

use App\Concrete\BasicSupportHandler;
use App\Concrete\EngineeringHandler;
use App\Concrete\ManagementHandler;
use App\Concrete\NotFoundHandler;
use App\Concrete\TechnicalSupportHandler;
use App\Http\Requests\TicketRequest;
use Illuminate\Http\Request;


class TicketController extends Controller
{
    public function store(TicketRequest $request)
    {
        $ticket = $request->validated();

        $basic = new BasicSupportHandler($ticket);
        $technical = new TechnicalSupportHandler($ticket);
        $engineering = new EngineeringHandler($ticket);
        $menage = new ManagementHandler($ticket);
        $notFound = new NotFoundHandler($ticket);

        $basic->setNext($technical)->setNext($engineering)->setNext($menage)->setNext($notFound);

        return $basic->handle($ticket);

    }
}
