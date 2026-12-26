<?php

namespace Nordlet\Account\Types;

enum FeedbackSubmitAccountRequestCategory: string
{
    case Bug = "bug";
    case Feature = "feature";
    case Friction = "friction";
    case General = "general";
}
