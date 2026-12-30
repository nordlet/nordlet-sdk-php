<?php

namespace Nordlet\Declarations\Types;

enum HuTerminationCalculateDeclarationsResponsePeriodsItemKind: string
{
    case Worked = "worked";
    case SickEmployer = "sick_employer";
    case Release = "release";
}
