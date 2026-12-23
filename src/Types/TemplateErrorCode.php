<?php

namespace Nexmail\Types;

enum TemplateErrorCode: string
{
    case ClarificationRequired = "clarification_required";
    case GenerationFailed = "generation_failed";
}
