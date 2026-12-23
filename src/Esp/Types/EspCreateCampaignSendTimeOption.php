<?php

namespace Nexmail\Esp\Types;

enum EspCreateCampaignSendTimeOption: string
{
    case Scheduled = "scheduled";
    case SmartSendTime = "smart_send_time";
    case SendNow = "send_now";
    case TimezoneOptimized = "timezone_optimized";
    case Throttled = "throttled";
}
