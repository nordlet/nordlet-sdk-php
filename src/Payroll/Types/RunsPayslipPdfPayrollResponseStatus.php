<?php

namespace Nordlet\Payroll\Types;

enum RunsPayslipPdfPayrollResponseStatus: string
{
    case Draft = "draft";
    case Approved = "approved";
    case Reversed = "reversed";
    case Cancelled = "cancelled";
}
