<?php

namespace Nexmail\Types;

enum ClickTrackingDomainStatus: string
{
    case PendingDns = "pending_dns";
    case PendingCert = "pending_cert";
    case Verifying = "verifying";
    case Active = "active";
    case Failed = "failed";
    case Removing = "removing";
    case Removed = "removed";
}
