<?php

namespace Nexmail\Types;

enum AcceptedMessageChannel: string
{
    case Email = "email";
    case Push = "push";
}
