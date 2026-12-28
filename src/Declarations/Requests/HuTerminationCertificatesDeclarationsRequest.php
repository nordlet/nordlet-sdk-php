<?php

namespace Nordlet\Declarations\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestTerminationType;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestGarnishmentsItem;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsRequest extends JsonSerializableType
{
    /**
     * @var string $employeeId
     */
    #[JsonProperty('employeeId')]
    public string $employeeId;

    /**
     * @var ?DateTime $terminationDate
     */
    #[JsonProperty('terminationDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $terminationDate;

    /**
     * @var ?value-of<HuTerminationCertificatesDeclarationsRequestTerminationType> $terminationType
     */
    #[JsonProperty('terminationType')]
    public ?string $terminationType;

    /**
     * @var ?int $taxYear
     */
    #[JsonProperty('taxYear')]
    public ?int $taxYear;

    /**
     * @var ?int $childrenUnder16
     */
    #[JsonProperty('childrenUnder16')]
    public ?int $childrenUnder16;

    /**
     * @var ?int $disabledChildren
     */
    #[JsonProperty('disabledChildren')]
    public ?int $disabledChildren;

    /**
     * @var ?int $paternityLeaveDays
     */
    #[JsonProperty('paternityLeaveDays')]
    public ?int $paternityLeaveDays;

    /**
     * @var ?int $parentalLeaveDays
     */
    #[JsonProperty('parentalLeaveDays')]
    public ?int $parentalLeaveDays;

    /**
     * @var ?int $unpaidLeaveOver30Days
     */
    #[JsonProperty('unpaidLeaveOver30Days')]
    public ?int $unpaidLeaveOver30Days;

    /**
     * @var ?array<HuTerminationCertificatesDeclarationsRequestGarnishmentsItem> $garnishments
     */
    #[JsonProperty('garnishments'), ArrayType([HuTerminationCertificatesDeclarationsRequestGarnishmentsItem::class])]
    public ?array $garnishments;

    /**
     * @var ?bool $includeHtml
     */
    #[JsonProperty('includeHtml')]
    public ?bool $includeHtml;

    /**
     * @param array{
     *   employeeId: string,
     *   terminationDate?: ?DateTime,
     *   terminationType?: ?value-of<HuTerminationCertificatesDeclarationsRequestTerminationType>,
     *   taxYear?: ?int,
     *   childrenUnder16?: ?int,
     *   disabledChildren?: ?int,
     *   paternityLeaveDays?: ?int,
     *   parentalLeaveDays?: ?int,
     *   unpaidLeaveOver30Days?: ?int,
     *   garnishments?: ?array<HuTerminationCertificatesDeclarationsRequestGarnishmentsItem>,
     *   includeHtml?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employeeId = $values['employeeId'];
        $this->terminationDate = $values['terminationDate'] ?? null;
        $this->terminationType = $values['terminationType'] ?? null;
        $this->taxYear = $values['taxYear'] ?? null;
        $this->childrenUnder16 = $values['childrenUnder16'] ?? null;
        $this->disabledChildren = $values['disabledChildren'] ?? null;
        $this->paternityLeaveDays = $values['paternityLeaveDays'] ?? null;
        $this->parentalLeaveDays = $values['parentalLeaveDays'] ?? null;
        $this->unpaidLeaveOver30Days = $values['unpaidLeaveOver30Days'] ?? null;
        $this->garnishments = $values['garnishments'] ?? null;
        $this->includeHtml = $values['includeHtml'] ?? null;
    }
}
