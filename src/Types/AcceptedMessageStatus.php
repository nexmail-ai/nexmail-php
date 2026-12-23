<?php

namespace Nexmail\Types;

enum AcceptedMessageStatus: string
{
    case Queued = "queued";
    case Sent = "sent";
    case Delivered = "delivered";
    case Bounced = "bounced";
    case Complained = "complained";
    case Failed = "failed";
}
