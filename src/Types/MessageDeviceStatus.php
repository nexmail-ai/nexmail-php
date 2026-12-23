<?php

namespace Nexmail\Types;

enum MessageDeviceStatus: string
{
    case Sent = "sent";
    case Failed = "failed";
}
