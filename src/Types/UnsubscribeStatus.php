<?php

namespace Nexmail\Types;

enum UnsubscribeStatus: string
{
    case Unsubscribed = "unsubscribed";
    case NotSubscribed = "not_subscribed";
}
