<?php

namespace Nexmail\Types;

enum PrivacyRequestStatus: string
{
    case Processing = "processing";
    case Completed = "completed";
    case Failed = "failed";
}
