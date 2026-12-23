<?php

namespace Nexmail\Types;

enum TicketAbTestResultDecidedBy: string
{
    case ZTest = "z-test";
    case RevenueLift = "revenue-lift";
    case InconclusiveTimeout = "inconclusive-timeout";
    case EspReported = "esp-reported";
}
