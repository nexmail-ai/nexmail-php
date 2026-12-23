<?php

namespace Nexmail\Types;

enum KnowledgeEntryStatus: string
{
    case Proposed = "proposed";
    case Active = "active";
    case Rejected = "rejected";
    case Stale = "stale";
    case Superseded = "superseded";
}
