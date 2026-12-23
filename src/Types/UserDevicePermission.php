<?php

namespace Nexmail\Types;

enum UserDevicePermission: string
{
    case NotDetermined = "not_determined";
    case Denied = "denied";
    case Provisional = "provisional";
    case Granted = "granted";
}
