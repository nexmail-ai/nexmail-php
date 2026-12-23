<?php

namespace Nexmail\Types;

enum SendingDnsRecordStatus: string
{
    case Verified = "verified";
    case Pending = "pending";
    case Failed = "failed";
    case NotChecked = "not_checked";
}
