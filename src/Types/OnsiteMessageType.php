<?php

namespace Nexmail\Types;

enum OnsiteMessageType: string
{
    case Identify = "identify";
    case Track = "track";
    case Page = "page";
}
