<?php

namespace Nexmail\Types;

enum BulkProductResultStatus: string
{
    case Upserted = "upserted";
    case Failed = "failed";
}
