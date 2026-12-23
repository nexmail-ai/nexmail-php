<?php

namespace Nexmail\Esp\Types;

enum EspCreateCampaignEditorType: string
{
    case Code = "code";
    case DragAndDrop = "drag_and_drop";
    case Hybrid = "hybrid";
}
