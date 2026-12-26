<?php

namespace Nordlet\Billing\Types;

enum FlatRateCreateBillingRequestInterval: string
{
    case Month = "month";
    case Year = "year";
}
