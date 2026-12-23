<?php

namespace Nexmail\Types;

enum SuppressionScope: string
{
    case Global_ = "global";
    case Client = "client";
}
