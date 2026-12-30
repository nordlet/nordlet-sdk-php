<?php

namespace Nordlet\Payroll\Types;

enum TerminationsCalculatePayrollResponseExitFilingPayloadFormat: string
{
    case Xml = "xml";
    case Dsn = "dsn";
    case Json = "json";
}
