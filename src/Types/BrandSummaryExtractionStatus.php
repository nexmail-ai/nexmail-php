<?php

namespace Nexmail\Types;

enum BrandSummaryExtractionStatus: string
{
    case NotStarted = "not_started";
    case Pending = "pending";
    case InProgress = "in_progress";
    case Completed = "completed";
    case Failed = "failed";
}
