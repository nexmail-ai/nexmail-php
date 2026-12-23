<?php

namespace Nexmail\Types;

enum PreflightFindingSeverity: string
{
    case Blocker = "blocker";
    case Warning = "warning";
    case Info = "info";
}
