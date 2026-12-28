<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployment extends JsonSerializableType
{
    /**
     * @var ?string $contractNo
     */
    #[JsonProperty('contractNo')]
    public ?string $contractNo;

    /**
     * @var string $employmentCode
     */
    #[JsonProperty('employmentCode')]
    public string $employmentCode;

    /**
     * @var ?string $positionTitle
     */
    #[JsonProperty('positionTitle')]
    public ?string $positionTitle;

    /**
     * @var ?string $feor
     */
    #[JsonProperty('feor')]
    public ?string $feor;

    /**
     * @var ?string $weeklyHours
     */
    #[JsonProperty('weeklyHours')]
    public ?string $weeklyHours;

    /**
     * @var ?DateTime $startDate
     */
    #[JsonProperty('startDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $startDate;

    /**
     * @var DateTime $endDate
     */
    #[JsonProperty('endDate'), Date(Date::TYPE_DATE)]
    public DateTime $endDate;

    /**
     * @var ?int $calendarDaysDuration
     */
    #[JsonProperty('calendarDaysDuration')]
    public ?int $calendarDaysDuration;

    /**
     * @param array{
     *   employmentCode: string,
     *   endDate: DateTime,
     *   contractNo?: ?string,
     *   positionTitle?: ?string,
     *   feor?: ?string,
     *   weeklyHours?: ?string,
     *   startDate?: ?DateTime,
     *   calendarDaysDuration?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->contractNo = $values['contractNo'] ?? null;
        $this->employmentCode = $values['employmentCode'];
        $this->positionTitle = $values['positionTitle'] ?? null;
        $this->feor = $values['feor'] ?? null;
        $this->weeklyHours = $values['weeklyHours'] ?? null;
        $this->startDate = $values['startDate'] ?? null;
        $this->endDate = $values['endDate'];
        $this->calendarDaysDuration = $values['calendarDaysDuration'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
