<?php

namespace Nexmail\Types;

enum SuppressionReason: string
{
    case HardBounce = "hard_bounce";
    case Complaint = "complaint";
    case Unsubscribe = "unsubscribe";
    case Manual = "manual";
    case Imported = "imported";
}
