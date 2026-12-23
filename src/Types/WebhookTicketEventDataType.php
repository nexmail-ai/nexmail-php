<?php

namespace Nexmail\Types;

enum WebhookTicketEventDataType: string
{
    case Email = "email";
    case Section = "section";
    case ConceptPack = "concept_pack";
}
