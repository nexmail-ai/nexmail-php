<?php

namespace Nexmail\Types;

enum BrandPlan: string
{
    case WhiteGloveTrial = "white_glove_trial";
    case WhiteGlove = "white_glove";
    case FigmaOnly = "figma_only";
}
