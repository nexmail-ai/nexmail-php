<?php

namespace Nexmail\Types;

enum BulkSubscribeStatus: string
{
    case Subscribed = "subscribed";
    case AlreadySubscribed = "already_subscribed";
    case Pending = "pending";
    case Failed = "failed";
}
