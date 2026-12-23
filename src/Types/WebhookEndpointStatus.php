<?php

namespace Nexmail\Types;

enum WebhookEndpointStatus: string
{
    case Active = "active";
    case Disabled = "disabled";
}
