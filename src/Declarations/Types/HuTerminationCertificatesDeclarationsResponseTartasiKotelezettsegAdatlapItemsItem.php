<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlapItemsItem extends JsonSerializableType
{
    /**
     * @var string $decisionNumber
     */
    #[JsonProperty('decisionNumber')]
    public string $decisionNumber;

    /**
     * @var ?string $courtName
     */
    #[JsonProperty('courtName')]
    public ?string $courtName;

    /**
     * @var string $beneficiary
     */
    #[JsonProperty('beneficiary')]
    public string $beneficiary;

    /**
     * @var ?string $beneficiaryBankAccount
     */
    #[JsonProperty('beneficiaryBankAccount')]
    public ?string $beneficiaryBankAccount;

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
     * @var ?string $arrearsAmount
     */
    #[JsonProperty('arrearsAmount')]
    public ?string $arrearsAmount;

    /**
     * @var ?DateTime $startDate
     */
    #[JsonProperty('startDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $startDate;

    /**
     * @var ?string $notes
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @param array{
     *   decisionNumber: string,
     *   beneficiary: string,
     *   courtName?: ?string,
     *   beneficiaryBankAccount?: ?string,
     *   monthlyAmount?: ?string,
     *   totalAwardedAmount?: ?string,
     *   deductedToDate?: ?DateTime,
     *   arrearsAmount?: ?string,
     *   startDate?: ?DateTime,
     *   notes?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->decisionNumber = $values['decisionNumber'];
        $this->courtName = $values['courtName'] ?? null;
        $this->beneficiary = $values['beneficiary'];
        $this->beneficiaryBankAccount = $values['beneficiaryBankAccount'] ?? null;
        $this->monthlyAmount = $values['monthlyAmount'] ?? null;
        $this->totalAwardedAmount = $values['totalAwardedAmount'] ?? null;
        $this->deductedToDate = $values['deductedToDate'] ?? null;
        $this->arrearsAmount = $values['arrearsAmount'] ?? null;
        $this->startDate = $values['startDate'] ?? null;
        $this->notes = $values['notes'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
