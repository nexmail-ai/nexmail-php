<?php

namespace Nexmail\Types;

enum OnsiteIngestResultDropped: string
{
    case Consent = "consent";
    case Bot = "bot";
}
