<?php

namespace Nexmail\Esp\Types;

enum EspExportTemplateMode: string
{
    case Update = "update";
    case CreateNew = "create_new";
}
