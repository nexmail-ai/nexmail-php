<?php

namespace Nexmail\Types;

enum WebhookTicketEventType: string
{
    case TicketStarted = "ticket.started";
    case TicketPublished = "ticket.published";
    case TicketRevised = "ticket.revised";
    case TicketRevisionOpened = "ticket.revision_opened";
    case TicketApproved = "ticket.approved";
    case TicketDelivered = "ticket.delivered";
    case TicketScheduled = "ticket.scheduled";
    case TicketSent = "ticket.sent";
    case TicketBlocked = "ticket.blocked";
    case TicketUnblocked = "ticket.unblocked";
    case TicketCancelled = "ticket.cancelled";
    case TicketMissed = "ticket.missed";
    case TicketStatusChanged = "ticket.status_changed";
}
