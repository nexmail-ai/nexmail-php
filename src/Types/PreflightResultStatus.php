<?php

namespace Nexmail\Types;

enum PreflightResultStatus: string
{
    case Pass = "pass";
    case Warnings = "warnings";
    case Blocked = "blocked";
}
