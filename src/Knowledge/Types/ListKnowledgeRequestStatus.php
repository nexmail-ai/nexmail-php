<?php

namespace Nexmail\Knowledge\Types;

enum ListKnowledgeRequestStatus: string
{
    case Proposed = "proposed";
    case Active = "active";
    case Rejected = "rejected";
    case Stale = "stale";
    case Superseded = "superseded";
}
