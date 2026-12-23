<?php

namespace Nexmail\Esp\Types;

enum EspExportTemplateEditorType: string
{
    case Code = "code";
    case DragAndDrop = "drag_and_drop";
    case Hybrid = "hybrid";
}
