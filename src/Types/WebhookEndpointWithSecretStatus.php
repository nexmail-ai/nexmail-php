<?php

namespace Nexmail\Types;

enum WebhookEndpointWithSecretStatus: string
{
    case Active = "active";
    case Disabled = "disabled";
}
