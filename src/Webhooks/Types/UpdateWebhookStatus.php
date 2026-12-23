<?php

namespace Nexmail\Webhooks\Types;

enum UpdateWebhookStatus: string
{
    case Active = "active";
    case Disabled = "disabled";
}
