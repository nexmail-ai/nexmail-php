<?php

namespace Nexmail\Types;

enum SendingDnsRecordPurpose: string
{
    case Dkim = "dkim";
    case MailFrom = "mail_from";
    case Dmarc = "dmarc";
}
