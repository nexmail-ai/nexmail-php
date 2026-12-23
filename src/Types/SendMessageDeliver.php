<?php

namespace Nexmail\Types;

enum SendMessageDeliver: string
{
    case All = "all";
    case FirstReachable = "first_reachable";
}
