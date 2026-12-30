<?php

namespace Nordlet\Payroll\Types;

enum TerminationsCalculatePayrollResponseExitFilingDeadlineUnit: string
{
    case Calendar = "calendar";
    case Working = "working";
    case NextPayroll = "next_payroll";
}
