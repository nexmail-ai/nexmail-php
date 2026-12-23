<?php

namespace Nexmail\Types;

enum SendingDomainStatus: string
{
    case Pending = "pending";
    case Verified = "verified";
    case Failed = "failed";
}
