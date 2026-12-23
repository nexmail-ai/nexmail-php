<?php

namespace Nexmail\Tickets\Types;

enum CreateTicketType: string
{
    case Email = "email";
    case Section = "section";
}
