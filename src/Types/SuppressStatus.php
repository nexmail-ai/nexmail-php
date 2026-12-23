<?php

namespace Nexmail\Types;

enum SuppressStatus: string
{
    case Suppressed = "suppressed";
    case AlreadySuppressed = "already_suppressed";
}
