<?php

namespace Nexmail\Types;

enum TicketType: string
{
    case Email = "email";
    case Section = "section";
    case ConceptPack = "concept_pack";
}
