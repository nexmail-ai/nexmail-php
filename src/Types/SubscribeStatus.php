<?php

namespace Nexmail\Types;

enum SubscribeStatus: string
{
    case Subscribed = "subscribed";
    case AlreadySubscribed = "already_subscribed";
    case Pending = "pending";
}
