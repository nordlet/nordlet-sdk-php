<?php

namespace Nordlet\Declarations\Types;

enum HuTerminationCalculateDeclarationsResponseLeaveYearsItemSource: string
{
    case LeaveBalance = "leave_balance";
    case Statutory = "statutory";
}
