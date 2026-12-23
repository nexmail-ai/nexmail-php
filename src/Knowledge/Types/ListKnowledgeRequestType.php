<?php

namespace Nexmail\Knowledge\Types;

enum ListKnowledgeRequestType: string
{
    case Fact = "fact";
    case Rule = "rule";
    case Preference = "preference";
    case Claim = "claim";
    case Audience = "audience";
    case ValueProp = "value_prop";
    case Dont = "dont";
}
