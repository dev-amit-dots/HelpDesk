<?php

namespace App\Enums;

enum TicketStatus: string
{
    case NEW = 'New';
    case OPEN = 'Open';
    case IN_PROGRESS = 'In Progress';
    case WAITING_CUSTOMER = 'Waiting for Customer';
    case RESOLVED = 'Resolved';
    case CLOSED = 'Closed';
}
