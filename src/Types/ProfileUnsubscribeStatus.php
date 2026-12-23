<?php

namespace Nexmail\Types;

enum ProfileUnsubscribeStatus: string
{
    case Unsubscribed = "unsubscribed";
    case AlreadyUnsubscribed = "already_unsubscribed";
}
