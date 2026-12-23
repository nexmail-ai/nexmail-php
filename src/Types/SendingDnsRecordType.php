<?php

namespace Nexmail\Types;

enum SendingDnsRecordType: string
{
    case Cname = "CNAME";
    case Txt = "TXT";
    case Mx = "MX";
}
