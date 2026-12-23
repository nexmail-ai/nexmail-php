<?php

namespace Nexmail\Types;

enum SendingDomainSendingState: string
{
    case Active = "active";
    case Paused = "paused";
    case AutoPaused = "auto_paused";
}
