<?php

namespace Nexmail\Types;

enum SendingDmarcStatus: string
{
    case Found = "found";
    case Inherited = "inherited";
    case Missing = "missing";
    case NotChecked = "not_checked";
}
