<?php

namespace Nexmail\Types;

enum MessageChannel: string
{
    case Email = "email";
    case Push = "push";
}
