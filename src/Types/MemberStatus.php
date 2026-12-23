<?php

namespace Nexmail\Types;

enum MemberStatus: string
{
    case Subscribed = "subscribed";
    case Unsubscribed = "unsubscribed";
    case Pending = "pending";
}
