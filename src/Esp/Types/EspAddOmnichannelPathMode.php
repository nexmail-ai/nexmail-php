<?php

namespace Nexmail\Esp\Types;

enum EspAddOmnichannelPathMode: string
{
    case Update = "update";
    case CreateNew = "create_new";
}
