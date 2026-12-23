<?php

namespace Nexmail\Templates\Types;

enum GenerateTemplateOnUnresolved: string
{
    case BestEffort = "best_effort";
    case Ask = "ask";
}
