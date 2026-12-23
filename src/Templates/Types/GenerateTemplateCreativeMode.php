<?php

namespace Nexmail\Templates\Types;

enum GenerateTemplateCreativeMode: string
{
    case TextHeavy = "text-heavy";
    case Structured = "structured";
    case Balanced = "balanced";
    case Expressive = "expressive";
}
