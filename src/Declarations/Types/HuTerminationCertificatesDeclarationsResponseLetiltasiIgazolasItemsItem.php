<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolasItemsItem extends JsonSerializableType
{
    /**
     * @var string $creditor
     */
    #[JsonProperty('creditor')]
    public string $creditor;

    /**
     * @var ?string $caseNumber
     */
    #[JsonProperty('caseNumber')]
    public ?string $caseNumber;

    /**
     * @var ?string $basis
     */
    #[JsonProperty('basis')]
    public ?string $basis;

    /**
     * @var ?DateTime $startDate
     */
    #[JsonProperty('startDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $startDate;

    /**
     * @var ?string $monthlyAmount
     */
    #[JsonProperty('monthlyAmount')]
    public ?string $monthlyAmount;

    /**
     * @var ?string $totalAwardedAmount
     */
    #[JsonProperty('totalAwardedAmount')]
    public ?string $totalAwardedAmount;

    /**
     * @var ?DateTime $deductedToDate
     */
    #[JsonProperty('deductedToDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $deductedToDate;

    /**
     * @var ?string $remainingAmount
     */
    #[JsonProperty('remainingAmount')]
    public ?string $remainingAmount;

    /**
     * @var ?string $beneficiaryBankAccount
     */
    #[JsonProperty('beneficiaryBankAccount')]
    public ?string $beneficiaryBankAccount;

    /**
     * @param array{
     *   creditor: string,
     *   caseNumber?: ?string,
     *   basis?: ?string,
     *   startDate?: ?DateTime,
     *   monthlyAmount?: ?string,
     *   totalAwardedAmount?: ?string,
     *   deductedToDate?: ?DateTime,
     *   remainingAmount?: ?string,
     *   beneficiaryBankAccount?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->creditor = $values['creditor'];
        $this->caseNumber = $values['caseNumber'] ?? null;
        $this->basis = $values['basis'] ?? null;
        $this->startDate = $values['startDate'] ?? null;
        $this->monthlyAmount = $values['monthlyAmount'] ?? null;
        $this->totalAwardedAmount = $values['totalAwardedAmount'] ?? null;
        $this->deductedToDate = $values['deductedToDate'] ?? null;
        $this->remainingAmount = $values['remainingAmount'] ?? null;
        $this->beneficiaryBankAccount = $values['beneficiaryBankAccount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
