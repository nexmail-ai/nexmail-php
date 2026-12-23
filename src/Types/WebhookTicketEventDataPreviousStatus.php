<?php

namespace Nexmail\Types;

enum WebhookTicketEventDataPreviousStatus: string
{
    case Queued = "queued";
    case InProduction = "in_production";
    case InReview = "in_review";
    case Scheduled = "scheduled";
    case Delivered = "delivered";
    case Sent = "sent";
    case Missed = "missed";
    case Cancelled = "cancelled";
}
