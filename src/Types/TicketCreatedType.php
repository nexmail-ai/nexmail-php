<?php

namespace Nexmail\Types;

enum TicketCreatedType: string
{
    case Email = "email";
    case Section = "section";
    case ConceptPack = "concept_pack";
}
