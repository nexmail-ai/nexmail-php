<?php

namespace Nexmail\Types;

enum WebhookEndpointWithSecretEnabledEventsItem: string
{
    case BrandExtractionCompleted = "brand.extraction.completed";
    case BrandExtractionFailed = "brand.extraction.failed";
    case EmailGenerated = "email.generated";
    case EmailGenerationFailed = "email.generation.failed";
    case EmailUpdated = "email.updated";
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
    case MessageSent = "message.sent";
    case MessageDelivered = "message.delivered";
    case MessageBounced = "message.bounced";
    case MessageComplained = "message.complained";
    case MessageOpened = "message.opened";
    case MessageClicked = "message.clicked";
    case MessageFailed = "message.failed";
    case Ping = "ping";
}
