<?php

namespace Nexmail\Templates\Types;

enum EditTemplateOnUnresolved: string
{
    case BestEffort = "best_effort";
    case Ask = "ask";
}
