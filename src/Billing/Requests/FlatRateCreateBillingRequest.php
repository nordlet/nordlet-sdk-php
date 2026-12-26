<?php

namespace Nordlet\Billing\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Billing\Types\FlatRateCreateBillingRequestLocale;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Billing\Types\FlatRateCreateBillingRequestPlan;
use Nordlet\Billing\Types\FlatRateCreateBillingRequestInterval;

class FlatRateCreateBillingRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<FlatRateCreateBillingRequestLocale> $locale
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?value-of<FlatRateCreateBillingRequestPlan> $plan
     */
    #[JsonProperty('plan')]
    public ?string $plan;

    /**
     * @var ?value-of<FlatRateCreateBillingRequestInterval> $interval
     */
    #[JsonProperty('interval')]
    public ?string $interval;

    /**
     * @var ?string $convertCompanyId
     */
    #[JsonProperty('convertCompanyId')]
    public ?string $convertCompanyId;

    /**
     * @param array{
     *   locale?: ?value-of<FlatRateCreateBillingRequestLocale>,
     *   plan?: ?value-of<FlatRateCreateBillingRequestPlan>,
     *   interval?: ?value-of<FlatRateCreateBillingRequestInterval>,
     *   convertCompanyId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->locale = $values['locale'] ?? null;
        $this->plan = $values['plan'] ?? null;
        $this->interval = $values['interval'] ?? null;
        $this->convertCompanyId = $values['convertCompanyId'] ?? null;
    }
}
