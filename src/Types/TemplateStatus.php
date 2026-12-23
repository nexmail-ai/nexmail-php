<?php

namespace Nexmail\Types;

enum TemplateStatus: string
{
    case Generating = "generating";
    case Ready = "ready";
    case NeedsInput = "needs_input";
    case Failed = "failed";
}
