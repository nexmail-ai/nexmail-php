<?php

namespace Nexmail\Types;

enum ClickTrackingDomainProblem: string
{
    case DnsMissing = "dns_missing";
    case DnsProxied = "dns_proxied";
    case DnsWrongTarget = "dns_wrong_target";
    case CaaBlocksAmazon = "caa_blocks_amazon";
    case CertificateFailed = "certificate_failed";
    case HttpsCheckFailed = "https_check_failed";
    case HostnameTaken = "hostname_taken";
    case Expired = "expired";
    case TrackingReverted = "tracking_reverted";
    case SendingDomainChanged = "sending_domain_changed";
}
