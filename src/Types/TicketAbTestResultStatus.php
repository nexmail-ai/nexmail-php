<?php

namespace Nexmail\Types;

enum TicketAbTestResultStatus: string
{
    case Pending = "pending";
    case Decided = "decided";
    case Inconclusive = "inconclusive";
}
