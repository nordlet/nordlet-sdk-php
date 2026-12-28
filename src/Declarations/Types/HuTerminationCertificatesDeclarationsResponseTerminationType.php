<?php

namespace Nordlet\Declarations\Types;

enum HuTerminationCertificatesDeclarationsResponseTerminationType: string
{
    case EmployerNotice = "employer_notice";
    case EmployeeNotice = "employee_notice";
    case MutualAgreement = "mutual_agreement";
    case Immediate = "immediate";
    case FixedTermExpiry = "fixed_term_expiry";
}
